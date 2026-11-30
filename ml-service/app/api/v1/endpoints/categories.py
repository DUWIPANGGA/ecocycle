from __future__ import annotations

from fastapi import APIRouter, Depends

from app.api.deps import get_catalog
from app.repositories.waste_repository import WasteCatalogRepository
from app.schemas.response import CategoryListResponse

router = APIRouter()


@router.get("/categories", response_model=CategoryListResponse, summary="List waste categories")
def list_categories(
    catalog: WasteCatalogRepository = Depends(get_catalog),
) -> CategoryListResponse:
    categories = catalog.categories

    return CategoryListResponse(
        message="Daftar kategori sampah berhasil diambil.",
        data=categories,
        meta={
            "total_categories": len(categories),
            "total_types": sum(len(category.types) for category in categories),
            "mode": "simulation",
        },
    )
