from __future__ import annotations

import hashlib

from app.core.config import Settings, get_settings
from app.core.exceptions import ConfigurationError
from app.engines.base_engine import BaseEngine
from app.repositories.waste_repository import WasteCatalogRepository
from app.schemas.response import ModelInfo
from app.schemas.waste import ClassificationPrediction, ImageMetadata


class MockEngine(BaseEngine):
    """Deterministic simulation engine used while no AI model is deployed.

    This engine does not perform inference. It selects a catalog entry from a
    hash of the uploaded bytes purely so the integration can be exercised.
    Results are always marked as simulation and confidence is always null.
    """

    name = "mock-engine"
    mode = "simulation"

    def __init__(
        self,
        catalog: WasteCatalogRepository,
        settings: Settings | None = None,
    ) -> None:
        self._catalog = catalog
        self._settings = settings or get_settings()

    @property
    def model_info(self) -> ModelInfo:
        return ModelInfo(
            name=self._settings.model_name,
            version=self._settings.model_version,
            status="not_deployed",
        )

    def is_available(self) -> bool:
        return True

    def predict(self, image_bytes: bytes, metadata: ImageMetadata) -> ClassificationPrediction:
        types = self._catalog.types
        if not types:
            raise ConfigurationError("Katalog sampah kosong, simulasi tidak dapat dijalankan.")

        digest = hashlib.sha256(image_bytes).digest()
        index = int.from_bytes(digest[:4], "big") % len(types)
        selected = types[index]

        return ClassificationPrediction(
            waste_name=selected.name,
            waste_slug=selected.slug,
            waste_category=selected.category,
            waste_category_name=selected.category_name,
            waste_category_slug=selected.category_slug,
            waste_type=selected.waste_type,
            confidence=None,
            mode="simulation",
        )
