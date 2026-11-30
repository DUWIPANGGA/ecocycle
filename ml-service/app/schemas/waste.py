from __future__ import annotations

from typing import Literal

from pydantic import BaseModel, Field

WasteTypeValue = Literal["wet", "dry", "unknown"]


class ImageMetadata(BaseModel):
    filename: str | None = None
    declared_content_type: str | None = None
    detected_format: str
    width: int = Field(ge=1)
    height: int = Field(ge=1)
    size_bytes: int = Field(ge=1)


class WasteTypeInfo(BaseModel):
    name: str
    slug: str
    description: str
    category: str
    category_name: str
    category_slug: str
    waste_type: WasteTypeValue


class WasteCategoryInfo(BaseModel):
    code: str
    name: str
    slug: str
    type: WasteTypeValue
    description: str
    types: list[WasteTypeInfo]


class ClassificationPrediction(BaseModel):
    waste_name: str
    waste_slug: str | None = None
    waste_category: str
    waste_category_name: str
    waste_category_slug: str
    waste_type: WasteTypeValue
    confidence: float | None = None
    mode: Literal["simulation", "production"] = "simulation"
    predicted_class: str | None = None
    class_probabilities: dict[str, float] = Field(default_factory=dict)
    image_features: dict[str, float] = Field(default_factory=dict)
