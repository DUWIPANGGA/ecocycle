from __future__ import annotations

from typing import Literal

from pydantic import BaseModel

from app.schemas.waste import ImageMetadata, WasteCategoryInfo


class ProcessingInfo(BaseModel):
    recommendation: str
    alternatives: list[str]
    is_suitable: bool
    title: str
    description: str
    steps: list[str]
    safety_warning: list[str]


class ModelInfo(BaseModel):
    name: str | None
    version: str | None
    status: str


class AnalysisMetadata(BaseModel):
    processing_time_ms: int
    mode: Literal["simulation", "production"]
    engine: str
    image: ImageMetadata


class AnalysisData(BaseModel):
    waste_name: str | None
    waste_slug: str | None = None
    waste_category: str | None
    waste_category_name: str | None = None
    waste_category_slug: str | None = None
    waste_type: str | None
    confidence: float | None
    mode: Literal["simulation", "production"]
    analysis_mode: Literal["simulation", "production"]
    recommendation_type: str
    explanation: str
    processing: ProcessingInfo
    model: ModelInfo
    metadata: AnalysisMetadata
    predicted_class: str | None = None
    class_probabilities: dict[str, float] = {}
    destination: str | None = None
    destination_label: str | None = None
    destination_description: str | None = None
    fuzzy: dict[str, object] | None = None


class AnalysisResponse(BaseModel):
    success: bool = True
    status: str
    message: str
    data: AnalysisData


class HealthResponse(BaseModel):
    success: bool = True
    status: str
    message: str
    data: dict[str, object]


class CategoryListResponse(BaseModel):
    success: bool = True
    status: str = "ok"
    message: str
    data: list[WasteCategoryInfo]
    meta: dict[str, object]


class RecommendationInfo(BaseModel):
    type: str
    label: str
    title: str
    description: str
    applicable_waste_slugs: list[str]


class RecommendationListResponse(BaseModel):
    success: bool = True
    status: str = "ok"
    message: str
    data: list[RecommendationInfo]
    meta: dict[str, object]


class ModelStatusResponse(BaseModel):
    success: bool = True
    status: str
    message: str
    data: ModelInfo


class ErrorResponse(BaseModel):
    success: bool = False
    status: str = "error"
    message: str
    error_code: str
    detail: str
