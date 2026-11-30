from __future__ import annotations

from fastapi import APIRouter, Depends

from app.api.deps import get_classification_service
from app.schemas.response import ModelStatusResponse
from app.services.classification_service import ClassificationService

router = APIRouter()


@router.get("/model/status", response_model=ModelStatusResponse, summary="Model status")
def model_status(
    classification: ClassificationService = Depends(get_classification_service),
) -> ModelStatusResponse:
    model = classification.model_info
    deployed = model.status == "deployed"

    return ModelStatusResponse(
        status=model.status,
        message=(
            "Model AI aktif. Service berjalan dalam mode produksi."
            if deployed
            else "Model AI belum dideploy. Service berjalan dalam mode simulasi."
        ),
        data=model,
    )
