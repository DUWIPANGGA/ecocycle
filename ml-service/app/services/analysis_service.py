from __future__ import annotations

from time import perf_counter

from app.core.config import Settings, get_settings
from app.schemas.response import AnalysisData, AnalysisMetadata, ProcessingInfo
from app.services.classification_service import ClassificationService
from app.services.destination_service import DestinationDecision, DestinationService
from app.services.image_service import ImageService
from app.services.recommendation_service import RecommendationService


class AnalysisService:
    """Orchestrates image validation, classification, and destination advice."""

    def __init__(
        self,
        image_service: ImageService,
        classification_service: ClassificationService,
        recommendation_service: RecommendationService,
        destination_service: DestinationService,
        settings: Settings | None = None,
    ) -> None:
        self._image_service = image_service
        self._classification_service = classification_service
        self._recommendation_service = recommendation_service
        self._destination_service = destination_service
        self._settings = settings or get_settings()

    def analyze(
        self,
        content: bytes,
        *,
        filename: str | None = None,
        declared_content_type: str | None = None,
    ) -> AnalysisData:
        started_at = perf_counter()

        metadata = self._image_service.inspect(
            content,
            filename=filename,
            declared_content_type=declared_content_type,
        )
        prediction = self._classification_service.classify(content, metadata)

        decision: DestinationDecision | None = None
        if prediction.mode == "production" and prediction.predicted_class:
            decision = self._destination_service.decide(prediction)
            processing = self._processing_from_decision(decision)
        else:
            processing = self._recommendation_service.recommend(prediction)

        processing_time_ms = int((perf_counter() - started_at) * 1000)

        return AnalysisData(
            waste_name=prediction.waste_name,
            waste_slug=prediction.waste_slug,
            waste_category=prediction.waste_category,
            waste_category_name=prediction.waste_category_name,
            waste_category_slug=prediction.waste_category_slug,
            waste_type=prediction.waste_type,
            confidence=None if prediction.mode == "simulation" else prediction.confidence,
            mode=prediction.mode,
            analysis_mode=prediction.mode,
            recommendation_type=processing.recommendation,
            explanation=processing.description,
            processing=processing,
            model=self._classification_service.model_info,
            metadata=AnalysisMetadata(
                processing_time_ms=processing_time_ms,
                mode=prediction.mode,
                engine=self._classification_service.engine_name,
                image=metadata,
            ),
            predicted_class=prediction.predicted_class,
            class_probabilities=prediction.class_probabilities,
            destination=decision.destination if decision else None,
            destination_label=decision.label if decision else None,
            destination_description=decision.description if decision else None,
            fuzzy=decision.fuzzy if decision else None,
        )

    @staticmethod
    def _processing_from_decision(decision: DestinationDecision) -> ProcessingInfo:
        return ProcessingInfo(
            recommendation=decision.recommendation_type,
            alternatives=decision.alternatives,
            is_suitable=decision.is_suitable,
            title=decision.title,
            description=decision.description,
            steps=decision.steps,
            safety_warning=decision.safety_warning,
        )
