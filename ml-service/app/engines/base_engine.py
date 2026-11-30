from __future__ import annotations

from abc import ABC, abstractmethod

from app.schemas.response import ModelInfo
from app.schemas.waste import ClassificationPrediction, ImageMetadata


class BaseEngine(ABC):
    """Abstraction for a waste classification engine.

    A real model engine can be added later by implementing this interface
    without changing the API or service orchestration layers.
    """

    name: str
    mode: str

    @property
    @abstractmethod
    def model_info(self) -> ModelInfo:
        """Return metadata about the model backing this engine."""

    @abstractmethod
    def is_available(self) -> bool:
        """Return whether the engine can currently produce predictions."""

    @abstractmethod
    def predict(self, image_bytes: bytes, metadata: ImageMetadata) -> ClassificationPrediction:
        """Return a classification prediction for the image."""
