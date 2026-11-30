from __future__ import annotations

import pytest

from app.core.config import get_settings
from app.engines.cnn_engine import CnnEngine
from app.repositories.processing_rule_repository import ProcessingRuleRepository
from app.repositories.waste_repository import WasteCatalogRepository
from app.schemas.waste import ImageMetadata
from app.services.analysis_service import AnalysisService
from app.services.classification_service import ClassificationService
from app.services.destination_service import DestinationService
from app.services.image_service import ImageService
from app.services.recommendation_service import RecommendationService
from tests.conftest import make_image

pytest.importorskip("ai_edge_litert")


def _metadata(size: int = 64) -> ImageMetadata:
    return ImageMetadata(
        filename="sample.png",
        declared_content_type="image/png",
        detected_format="png",
        width=size,
        height=size,
        size_bytes=size,
    )


def _engine() -> CnnEngine:
    engine = CnnEngine(get_settings())
    if not engine.is_available():
        pytest.skip(f"Model TFLite tidak tersedia: {engine.load_error}")
    return engine


def test_cnn_engine_produces_four_class_probabilities() -> None:
    engine = _engine()

    prediction = engine.predict(make_image(size=(96, 96), color=(120, 180, 90)), _metadata())

    assert prediction.mode == "production"
    assert prediction.predicted_class in {
        "Hazardous",
        "Non-Recyclable",
        "Organic",
        "Recyclable",
    }
    assert prediction.confidence is not None
    assert 0.0 <= prediction.confidence <= 1.0
    assert set(prediction.class_probabilities) == {
        "Hazardous",
        "Non-Recyclable",
        "Organic",
        "Recyclable",
    }
    assert abs(sum(prediction.class_probabilities.values()) - 1.0) < 1e-3
    assert prediction.waste_type in {"wet", "dry"}
    assert "moisture_proxy" in prediction.image_features
    assert engine.model_info.status == "deployed"


def test_analysis_service_with_real_model_returns_destination() -> None:
    engine = _engine()
    settings = get_settings()
    service = AnalysisService(
        image_service=ImageService(settings),
        classification_service=ClassificationService(engine, WasteCatalogRepository()),
        recommendation_service=RecommendationService(ProcessingRuleRepository()),
        destination_service=DestinationService(),
        settings=settings,
    )

    result = service.analyze(make_image(size=(96, 96), color=(40, 140, 40)))

    assert result.mode == "production"
    assert result.confidence is not None
    assert result.predicted_class is not None
    assert result.destination in {
        "pakan_maggot",
        "kompos",
        "daur_ulang",
        "penanganan_khusus",
        "tidak_disarankan",
    }
    assert result.destination_label
    assert result.recommendation_type in {
        "fertilizer",
        "animal_feed",
        "recycling",
        "not_suitable",
    }
    assert result.processing.recommendation == result.recommendation_type
