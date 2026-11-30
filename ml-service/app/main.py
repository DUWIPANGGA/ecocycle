from __future__ import annotations

import logging

from fastapi import FastAPI, Request
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
from starlette.exceptions import HTTPException as StarletteHTTPException

from app.api.deps import get_engine
from app.api.v1.endpoints.health import check_health
from app.api.v1.router import api_router
from app.core.config import get_settings
from app.core.exceptions import MLServiceError

logger = logging.getLogger("ecocycle.ml")
logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s %(levelname)s %(name)s %(message)s",
)


def _error_body(message: str, code: str) -> dict[str, object]:
    return {
        "success": False,
        "status": "error",
        "message": message,
        "error_code": code,
        "detail": message,
    }


def create_app() -> FastAPI:
    settings = get_settings()

    application = FastAPI(
        title=settings.app_name,
        version=settings.app_version,
        description=(
            "REST API untuk analisis sampah EcoCycle. Menjalankan model CNN "
            "MobileNetV2 (TFLite) dan rule-based + fuzzy destination advisor; "
            "otomatis fallback ke simulasi bila model tidak tersedia."
        ),
        docs_url="/docs",
        redoc_url="/redoc",
        openapi_url="/openapi.json",
    )

    application.add_middleware(
        CORSMiddleware,
        allow_origins=settings.allowed_origins,
        allow_credentials=False,
        allow_methods=["*"],
        allow_headers=["*"],
    )

    application.include_router(api_router, prefix=settings.api_prefix)

    # Laravel's health client probes /health; keep a non-versioned alias too.
    application.add_api_route(
        "/health",
        check_health,
        methods=["GET"],
        include_in_schema=False,
        tags=["health"],
    )

    @application.get("/", include_in_schema=False)
    def root() -> dict[str, object]:
        return {
            "service": settings.app_name,
            "version": settings.app_version,
            "status": "ok",
            "api_prefix": settings.api_prefix,
            "docs": "/docs",
            "model_status": get_engine().model_info.status,
        }

    @application.exception_handler(MLServiceError)
    async def handle_ml_error(_: Request, exc: MLServiceError) -> JSONResponse:
        return JSONResponse(
            status_code=exc.status_code,
            content=_error_body(exc.message, exc.error_code),
        )

    @application.exception_handler(RequestValidationError)
    async def handle_validation_error(
        _: Request, exc: RequestValidationError
    ) -> JSONResponse:
        errors = exc.errors()
        if errors:
            first = errors[0]
            location = ".".join(str(part) for part in first.get("loc", []))
            message = f"{location}: {first.get('msg', 'Data tidak valid.')}".strip(": ")
        else:
            message = "Data permintaan tidak valid."

        return JSONResponse(
            status_code=422,
            content=_error_body(message, "validation_error"),
        )

    @application.exception_handler(StarletteHTTPException)
    async def handle_http_error(_: Request, exc: StarletteHTTPException) -> JSONResponse:
        message = str(exc.detail)
        return JSONResponse(
            status_code=exc.status_code,
            content=_error_body(message, "http_error"),
        )

    @application.exception_handler(Exception)
    async def handle_unexpected_error(_: Request, exc: Exception) -> JSONResponse:
        logger.exception("Unhandled ML service error", exc_info=exc)
        return JSONResponse(
            status_code=500,
            content=_error_body(
                "Terjadi kesalahan internal pada ML Service.",
                "internal_error",
            ),
        )

    return application


app = create_app()


if __name__ == "__main__":
    import uvicorn

    settings = get_settings()
    uvicorn.run(
        "app.main:app",
        host=settings.host,
        port=settings.port,
        reload=settings.is_development,
    )
