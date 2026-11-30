from __future__ import annotations

import json
import threading
from io import BytesIO
from pathlib import Path

import numpy as np
from PIL import Image

from app.core.config import Settings, get_settings
from app.engines.base_engine import BaseEngine
from app.schemas.response import ModelInfo
from app.schemas.waste import ClassificationPrediction, ImageMetadata

CLASS_LABELS = {
    "Organic": {
        "waste_name": "Sampah Organik",
        "waste_category": "organic",
        "waste_category_name": "Sampah Organik Basah",
        "waste_category_slug": "sampah-organik-basah",
        "waste_type": "wet",
    },
    "Recyclable": {
        "waste_name": "Sampah Anorganik Daur Ulang",
        "waste_category": "inorganic",
        "waste_category_name": "Sampah Anorganik Kering",
        "waste_category_slug": "sampah-anorganik-kering",
        "waste_type": "dry",
    },
    "Non-Recyclable": {
        "waste_name": "Sampah Anorganik Non-Daur Ulang",
        "waste_category": "inorganic",
        "waste_category_name": "Sampah Anorganik Kering",
        "waste_category_slug": "sampah-anorganik-kering",
        "waste_type": "dry",
    },
    "Hazardous": {
        "waste_name": "Sampah Berbahaya (B3)",
        "waste_category": "hazardous",
        "waste_category_name": "Sampah Berbahaya (B3)",
        "waste_category_slug": "sampah-berbahaya",
        "waste_type": "dry",
    },
}


class CnnEngine(BaseEngine):
    """Runs the trained MobileNetV2 waste classifier exported to TFLite.

    Inference is performed with LiteRT (``ai-edge-litert``). Preprocessing
    matches training: RGB, 224x224 bilinear resize, ``x / 127.5 - 1.0``.
    """

    name = "mobilenetv2-tflite"
    mode = "production"
    input_size = (224, 224)

    def __init__(
        self,
        settings: Settings | None = None,
    ) -> None:
        self._settings = settings or get_settings()
        self._lock = threading.Lock()
        self._interpreter = None
        self._input_index: int | None = None
        self._output_index: int | None = None
        self._class_names: list[str] = []
        self._load_error: str | None = None
        self._load()

    def _load(self) -> None:
        model_path = self._settings.model_path
        try:
            if not model_path.is_file():
                raise FileNotFoundError(f"Model tidak ditemukan: {model_path}")

            self._class_names = self._read_class_names(model_path.parent)

            from ai_edge_litert.interpreter import Interpreter

            interpreter = Interpreter(model_path=str(model_path), num_threads=2)
            interpreter.allocate_tensors()
            self._interpreter = interpreter
            self._input_index = interpreter.get_input_details()[0]["index"]
            self._output_index = interpreter.get_output_details()[0]["index"]
        except Exception as exc:  # noqa: BLE001 - fallback handled by caller
            self._load_error = str(exc)
            self._interpreter = None

    @staticmethod
    def _read_class_names(models_dir: Path) -> list[str]:
        path = models_dir / "class_names.json"
        if not path.is_file():
            return list(CLASS_LABELS.keys())
        payload = json.loads(path.read_text(encoding="utf-8"))
        names = payload.get("class_names")
        if not isinstance(names, list) or not names:
            return list(CLASS_LABELS.keys())
        return [str(name) for name in names]

    @property
    def load_error(self) -> str | None:
        return self._load_error

    @property
    def model_info(self) -> ModelInfo:
        version = self._settings.model_version
        return ModelInfo(
            name=self._settings.model_name or self._settings.model_path.stem,
            version=version,
            status="deployed" if self.is_available() else "not_deployed",
        )

    def is_available(self) -> bool:
        return self._interpreter is not None

    def predict(self, image_bytes: bytes, metadata: ImageMetadata) -> ClassificationPrediction:
        if self._interpreter is None:
            raise RuntimeError(self._load_error or "Model AI tidak tersedia.")

        with Image.open(BytesIO(image_bytes)) as raw:
            image = raw.convert("RGB")

        features = self._extract_features(image)
        batch = self._preprocess(image)

        with self._lock:
            self._interpreter.set_tensor(self._input_index, batch)
            self._interpreter.invoke()
            output = self._interpreter.get_tensor(self._output_index)

        probabilities = np.asarray(output, dtype=np.float32).reshape(-1)
        if probabilities.size != len(self._class_names):
            raise RuntimeError(
                "Jumlah kelas model tidak sesuai dengan class_names.json."
            )

        total = float(probabilities.sum())
        if total > 0:
            probabilities = probabilities / total

        class_probabilities = {
            name: round(float(probabilities[index]), 6)
            for index, name in enumerate(self._class_names)
        }
        best_index = int(np.argmax(probabilities))
        predicted_class = self._class_names[best_index]
        confidence = float(probabilities[best_index])
        mapping = CLASS_LABELS.get(predicted_class, CLASS_LABELS["Non-Recyclable"])

        return ClassificationPrediction(
            waste_name=mapping["waste_name"],
            waste_slug=None,
            waste_category=mapping["waste_category"],
            waste_category_name=mapping["waste_category_name"],
            waste_category_slug=mapping["waste_category_slug"],
            waste_type=mapping["waste_type"],
            confidence=round(confidence, 6),
            mode="production",
            predicted_class=predicted_class,
            class_probabilities=class_probabilities,
            image_features=features,
        )

    def _preprocess(self, image: Image.Image) -> np.ndarray:
        resized = image.resize(self.input_size, Image.BILINEAR)
        array = np.asarray(resized, dtype=np.float32)
        normalized = array / 127.5 - 1.0
        return np.expand_dims(normalized, axis=0)

    @staticmethod
    def _extract_features(image: Image.Image) -> dict[str, float]:
        """Color-based proxies used by the fuzzy destination advisor.

        These are heuristics, not a physical measurement. Saturation and
        greenness approximate fresh/wet organic material while brightness
        helps separate dry, pale material such as leaves or cardboard.
        """

        sample = image.resize((64, 64), Image.BILINEAR)
        array = np.asarray(sample, dtype=np.float32) / 255.0
        red, green, blue = array[..., 0], array[..., 1], array[..., 2]
        max_channel = array.max(axis=-1)
        min_channel = array.min(axis=-1)
        saturation = np.where(
            max_channel > 0,
            (max_channel - min_channel) / np.maximum(max_channel, 1e-6),
            0.0,
        )
        greenness = np.clip(green - np.maximum(red, blue), 0.0, 1.0)

        mean_saturation = float(saturation.mean())
        mean_brightness = float(max_channel.mean())
        mean_greenness = float(greenness.mean())

        moisture = (
            0.55 * mean_saturation
            + 0.30 * mean_greenness
            + 0.15 * (1.0 - abs(mean_brightness - 0.5) * 2.0)
        )

        def clamp(value: float) -> float:
            return round(max(0.0, min(1.0, value)), 4)

        return {
            "saturation": clamp(mean_saturation),
            "brightness": clamp(mean_brightness),
            "greenness": clamp(mean_greenness),
            "moisture_proxy": clamp(moisture),
        }
