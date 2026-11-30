from __future__ import annotations

from app.api.deps import get_catalog, get_recommendation_service
from app.engines.mock_engine import MockEngine
from app.schemas.waste import ClassificationPrediction, ImageMetadata
from app.services.image_service import ImageService
from tests.conftest import make_image


def _metadata(size: int = 32) -> ImageMetadata:
    return ImageMetadata(
        filename="sample.png",
        declared_content_type="image/png",
        detected_format="png",
        width=size,
        height=size,
        size_bytes=size,
    )


def test_mock_engine_is_deterministic_and_never_claims_confidence() -> None:
    catalog = get_catalog()
    engine = MockEngine(catalog)
    image = make_image(color=(1, 2, 3))

    first = engine.predict(image, _metadata())
    second = engine.predict(image, _metadata())

    assert first == second
    assert first.mode == "simulation"
    assert first.confidence is None
    assert first.waste_slug in {item.slug for item in catalog.types}
    assert engine.model_info.status == "not_deployed"


def test_recommendation_rules_are_not_uniform_by_waste_type() -> None:
    service = get_recommendation_service()

    wet_feed = ClassificationPrediction(
        waste_name="Nasi Basi",
        waste_slug="nasi-basi",
        waste_category="organic",
        waste_category_name="Sampah Organik Basah",
        waste_category_slug="sampah-organik-basah",
        waste_type="wet",
        confidence=None,
    )
    dry_recycling = ClassificationPrediction(
        waste_name="Botol Plastik PET",
        waste_slug="botol-plastik-pet",
        waste_category="inorganic",
        waste_category_name="Sampah Anorganik Kering",
        waste_category_slug="sampah-anorganik-kering",
        waste_type="dry",
        confidence=None,
    )

    assert service.recommend(wet_feed).recommendation == "animal_feed"
    assert service.recommend(dry_recycling).recommendation == "recycling"


def test_image_service_metadata() -> None:
    service = ImageService()
    content = make_image(size=(20, 10))

    metadata = service.inspect(content, filename="photo.png", declared_content_type="image/png")

    assert metadata.detected_format == "png"
    assert metadata.width == 20
    assert metadata.height == 10
    assert metadata.size_bytes == len(content)
    assert metadata.filename == "photo.png"
