from __future__ import annotations

from typing import Annotated

from fastapi import APIRouter, Depends, File, Form, UploadFile

from app.api.deps import get_analysis_service
from app.core.config import Settings, get_settings
from app.schemas.response import AnalysisResponse
from app.services.analysis_service import AnalysisService
from app.utils.files import read_upload_limited

router = APIRouter()


@router.post(
    "/analyze",
    response_model=AnalysisResponse,
    summary="Analyze a waste image",
    description=(
        "Accepts a multipart image upload, runs the waste classifier, and "
        "returns the recommended destination (compost, maggot feed, recycling, "
        "or special handling). Falls back to a simulation result when no model "
        "is deployed."
    ),
)
async def analyze_waste(
    image: Annotated[UploadFile, File(description="JPEG, PNG, or WEBP image")],
    scan_id: Annotated[int | None, Form()] = None,
    user_id: Annotated[int | None, Form()] = None,
    settings: Settings = Depends(get_settings),
    analysis_service: AnalysisService = Depends(get_analysis_service),
) -> AnalysisResponse:
    content = await read_upload_limited(image, settings.max_image_size_bytes)

    try:
        data = analysis_service.analyze(
            content,
            filename=image.filename,
            declared_content_type=image.content_type,
        )
    finally:
        await image.close()

    simulated = data.metadata.mode == "simulation"

    return AnalysisResponse(
        status="simulated" if simulated else "completed",
        message=(
            "Analisis berhasil disimulasikan. Hasil ini bukan prediksi model AI."
            if simulated
            else "Analisis berhasil diselesaikan."
        ),
        data=data,
    )
