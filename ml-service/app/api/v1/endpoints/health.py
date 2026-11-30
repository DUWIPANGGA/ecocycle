from __future__ import annotations

from datetime import UTC, datetime
from time import monotonic

from fastapi import APIRouter, Depends

from app.api.deps import get_classification_service
from app.core.config import Settings, get_settings
from app.schemas.response import HealthResponse
from app.services.classification_service import ClassificationService

router = APIRouter()

_STARTED_AT = monotonic()


def check_health(
    settings: Settings = Depends(get_settings),
    classification: ClassificationService = Depends(get_classification_service),
) -> HealthResponse:
    model = classification.model_info

    return HealthResponse(
        status="ok",
        message="ML Service berjalan dengan baik.",
        data={
            "service": settings.app_name,
            "version": settings.app_version,
            "environment": settings.environment,
            "model_status": model.status,
            "model_deployed": model.status == "deployed",
            "engine": classification.engine_name,
            "uptime_seconds": int(monotonic() - _STARTED_AT),
            "max_image_size_bytes": settings.max_image_size_bytes,
            "timestamp": datetime.now(UTC).isoformat(),
        },
    )


@router.get("/health", response_model=HealthResponse, summary="Health check")
def health(
    settings: Settings = Depends(get_settings),
    classification: ClassificationService = Depends(get_classification_service),
) -> HealthResponse:
    return check_health(settings=settings, classification=classification)
