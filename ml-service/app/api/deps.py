from __future__ import annotations

from functools import lru_cache

from app.core.config import Settings, get_settings
from app.engines.base_engine import BaseEngine
from app.engines.cnn_engine import CnnEngine
from app.engines.mock_engine import MockEngine
from app.repositories.processing_rule_repository import ProcessingRuleRepository
from app.repositories.waste_repository import WasteCatalogRepository
from app.services.analysis_service import AnalysisService
from app.services.classification_service import ClassificationService
from app.services.destination_service import DestinationService
from app.services.image_service import ImageService
from app.services.recommendation_service import RecommendationService


@lru_cache(maxsize=1)
def get_catalog() -> WasteCatalogRepository:
    return WasteCatalogRepository()


@lru_cache(maxsize=1)
def get_rules() -> ProcessingRuleRepository:
    return ProcessingRuleRepository()


@lru_cache(maxsize=1)
def get_image_service() -> ImageService:
    return ImageService(get_settings())


def _build_engine(settings: Settings) -> BaseEngine:
    if settings.engine == "mock":
        return MockEngine(get_catalog(), settings)

    cnn_engine = CnnEngine(settings)
    if cnn_engine.is_available():
        return cnn_engine

    return MockEngine(get_catalog(), settings)


@lru_cache(maxsize=1)
def get_engine() -> BaseEngine:
    return _build_engine(get_settings())


@lru_cache(maxsize=1)
def get_classification_service() -> ClassificationService:
    return ClassificationService(
        engine=get_engine(),
        catalog=get_catalog(),
    )


@lru_cache(maxsize=1)
def get_recommendation_service() -> RecommendationService:
    return RecommendationService(get_rules())


@lru_cache(maxsize=1)
def get_destination_service() -> DestinationService:
    return DestinationService()


@lru_cache(maxsize=1)
def get_analysis_service() -> AnalysisService:
    return AnalysisService(
        image_service=get_image_service(),
        classification_service=get_classification_service(),
        recommendation_service=get_recommendation_service(),
        destination_service=get_destination_service(),
        settings=get_settings(),
    )
