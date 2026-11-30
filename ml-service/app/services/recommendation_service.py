from __future__ import annotations

from app.repositories.processing_rule_repository import ProcessingRuleRepository
from app.schemas.response import ProcessingInfo, RecommendationInfo
from app.schemas.waste import ClassificationPrediction


class RecommendationService:
    """Resolves rule-based processing recommendations for a classification."""

    def __init__(self, rules: ProcessingRuleRepository) -> None:
        self._rules = rules

    def recommend(self, prediction: ClassificationPrediction) -> ProcessingInfo:
        return self._rules.recommend(prediction)

    def list_recommendations(self) -> list[RecommendationInfo]:
        return self._rules.list_recommendations()
