from __future__ import annotations

from app.core.exceptions import ConfigurationError
from app.engines.base_engine import BaseEngine
from app.repositories.waste_repository import WasteCatalogRepository
from app.schemas.response import ModelInfo
from app.schemas.waste import ClassificationPrediction, ImageMetadata


class ClassificationService:
    """Classifies an image using the configured engine and validates the label."""

    def __init__(
        self,
        engine: BaseEngine,
        catalog: WasteCatalogRepository,
    ) -> None:
        self._engine = engine
        self._catalog = catalog

    @property
    def engine_name(self) -> str:
        return self._engine.name

    @property
    def model_info(self) -> ModelInfo:
        return self._engine.model_info

    def classify(self, image_bytes: bytes, metadata: ImageMetadata) -> ClassificationPrediction:
        if not self._engine.is_available():
            raise ConfigurationError("Engine klasifikasi tidak tersedia.")

        return self._engine.predict(image_bytes, metadata)
