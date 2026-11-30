from __future__ import annotations

import os
from dataclasses import dataclass
from functools import lru_cache
from pathlib import Path

from dotenv import load_dotenv

load_dotenv()

DEFAULT_MODELS_DIR = Path(__file__).resolve().parents[1] / "models"


def _as_bool(value: str | None, default: bool = False) -> bool:
    if value is None:
        return default
    return value.strip().lower() in {"1", "true", "yes", "on"}


@dataclass(frozen=True)
class Settings:
    app_name: str
    app_version: str
    environment: str
    api_prefix: str
    host: str
    port: int
    max_image_size_bytes: int
    max_image_pixels: int
    cors_origins: tuple[str, ...]
    model_name: str | None
    model_version: str | None
    model_status: str
    model_dir: str
    model_file: str
    engine: str
    review_conf_threshold: float
    review_margin_threshold: float

    @property
    def is_development(self) -> bool:
        return self.environment.lower() in {"development", "dev", "local"}

    @property
    def allowed_origins(self) -> list[str]:
        return list(self.cors_origins)

    @property
    def model_path(self) -> Path:
        return Path(self.model_dir) / self.model_file


@lru_cache(maxsize=1)
def get_settings() -> Settings:
    max_size_mb = int(os.getenv("MAX_IMAGE_SIZE_MB", "5"))
    origins = os.getenv("CORS_ORIGINS", "*")
    model_name = (os.getenv("ML_MODEL_NAME") or "").strip() or None
    model_version = (os.getenv("ML_MODEL_VERSION") or "").strip() or None

    return Settings(
        app_name=os.getenv("APP_NAME", "EcoCycle ML Service"),
        app_version=os.getenv("APP_VERSION", "1.0.0"),
        environment=os.getenv("ENVIRONMENT", "development"),
        api_prefix=os.getenv("API_PREFIX", "/api/v1"),
        host=os.getenv("HOST", "0.0.0.0"),
        port=int(os.getenv("PORT", "8001")),
        max_image_size_bytes=max(1, max_size_mb) * 1024 * 1024,
        max_image_pixels=max(1, int(os.getenv("MAX_IMAGE_PIXELS", "40000000"))),
        cors_origins=tuple(origin.strip() for origin in origins.split(",") if origin.strip()),
        model_name=model_name,
        model_version=model_version,
        model_status=os.getenv("ML_MODEL_STATUS", "not_deployed").lower(),
        model_dir=(os.getenv("ML_MODEL_DIR") or "").strip() or str(DEFAULT_MODELS_DIR),
        model_file=(os.getenv("ML_MODEL_FILE") or "").strip()
        or "mobilenetv2_waste_classifier.tflite",
        engine=(os.getenv("ML_ENGINE") or "auto").strip().lower(),
        review_conf_threshold=float(os.getenv("ML_REVIEW_CONF_THRESHOLD", "0.6")),
        review_margin_threshold=float(os.getenv("ML_REVIEW_MARGIN_THRESHOLD", "0.15")),
    )
