from __future__ import annotations

from fastapi import APIRouter

from app.api.v1.endpoints import analyze, categories, health, model, recommendations

api_router = APIRouter()
api_router.include_router(health.router, tags=["health"])
api_router.include_router(analyze.router, tags=["analysis"])
api_router.include_router(categories.router, tags=["catalog"])
api_router.include_router(recommendations.router, tags=["catalog"])
api_router.include_router(model.router, tags=["model"])
