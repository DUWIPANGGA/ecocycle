from __future__ import annotations

from app.schemas.waste import ClassificationPrediction
from app.services.destination_service import DestinationService


def _organic(probabilities: dict[str, float], moisture: float) -> ClassificationPrediction:
    return ClassificationPrediction(
        waste_name="Sampah Organik",
        waste_category="organic",
        waste_category_name="Sampah Organik Basah",
        waste_category_slug="sampah-organik-basah",
        waste_type="wet",
        confidence=max(probabilities.values()),
        mode="production",
        predicted_class="Organic",
        class_probabilities=probabilities,
        image_features={"moisture_proxy": moisture},
    )


def test_wet_confident_organic_routes_to_maggot_feed() -> None:
    service = DestinationService()
    prediction = _organic(
        {
            "Hazardous": 0.02,
            "Non-Recyclable": 0.03,
            "Organic": 0.88,
            "Recyclable": 0.07,
        },
        moisture=0.82,
    )

    decision = service.decide(prediction)

    assert decision.destination == "pakan_maggot"
    assert decision.recommendation_type == "animal_feed"
    assert decision.fuzzy is not None
    assert decision.fuzzy["decision"] == "pakan_maggot"
    assert decision.fuzzy["maggot_fitness"] >= 0.55


def test_dry_organic_routes_to_compost() -> None:
    service = DestinationService()
    prediction = _organic(
        {
            "Hazardous": 0.02,
            "Non-Recyclable": 0.03,
            "Organic": 0.85,
            "Recyclable": 0.10,
        },
        moisture=0.20,
    )

    decision = service.decide(prediction)

    assert decision.destination == "kompos"
    assert decision.recommendation_type == "fertilizer"
    assert decision.fuzzy["decision"] == "kompos"


def test_uncertain_organic_prefers_compost() -> None:
    service = DestinationService()
    prediction = _organic(
        {
            "Hazardous": 0.10,
            "Non-Recyclable": 0.25,
            "Organic": 0.55,
            "Recyclable": 0.10,
        },
        moisture=0.70,
    )

    decision = service.decide(prediction)

    assert decision.destination == "kompos"


def test_non_organic_classes_use_deterministic_rules() -> None:
    service = DestinationService()

    def prediction_for(label: str) -> ClassificationPrediction:
        return ClassificationPrediction(
            waste_name=label,
            waste_category="inorganic",
            waste_category_name="Sampah Anorganik Kering",
            waste_category_slug="sampah-anorganik-kering",
            waste_type="dry",
            confidence=0.8,
            mode="production",
            predicted_class=label,
            class_probabilities={label: 0.8},
            image_features={},
        )

    assert service.decide(prediction_for("Recyclable")).destination == "daur_ulang"
    assert service.decide(prediction_for("Recyclable")).recommendation_type == "recycling"
    assert service.decide(prediction_for("Hazardous")).destination == "penanganan_khusus"
    assert service.decide(prediction_for("Hazardous")).recommendation_type == "not_suitable"
    assert service.decide(prediction_for("Non-Recyclable")).destination == "tidak_disarankan"
