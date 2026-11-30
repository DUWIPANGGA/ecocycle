from __future__ import annotations

from fastapi import APIRouter, Depends

from app.api.deps import get_recommendation_service
from app.schemas.response import RecommendationListResponse
from app.services.recommendation_service import RecommendationService

router = APIRouter()


@router.get(
    "/recommendations",
    response_model=RecommendationListResponse,
    summary="List processing recommendations",
)
def list_recommendations(
    recommendation_service: RecommendationService = Depends(get_recommendation_service),
) -> RecommendationListResponse:
    recommendations = recommendation_service.list_recommendations()

    return RecommendationListResponse(
        message="Daftar rekomendasi pengolahan berhasil diambil.",
        data=recommendations,
        meta={"total": len(recommendations)},
    )
