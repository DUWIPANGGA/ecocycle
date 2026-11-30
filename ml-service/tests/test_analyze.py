from __future__ import annotations

from dataclasses import replace

import pytest
from fastapi.testclient import TestClient

from app.core.config import get_settings
from app.main import app
from tests.conftest import make_image

ALLOWED_RECOMMENDATIONS = {
    "fertilizer",
    "animal_feed",
    "recycling",
    "other",
    "not_suitable",
}


@pytest.mark.parametrize(
    ("image_format", "content_type", "detected"),
    [
        ("JPEG", "image/jpeg", "jpeg"),
        ("PNG", "image/png", "png"),
        ("WEBP", "image/webp", "webp"),
    ],
)
def test_analyze_accepts_supported_formats(
    client: TestClient,
    image_format: str,
    content_type: str,
    detected: str,
) -> None:
    response = client.post(
        "/api/v1/analyze",
        files={"image": (f"sample.{image_format.lower()}", make_image(image_format), content_type)},
    )

    assert response.status_code == 200
    body = response.json()
    assert body["success"] is True
    assert body["status"] == "simulated"
    assert "bukan prediksi model AI" in body["message"]

    data = body["data"]
    assert data["waste_name"]
    assert data["waste_slug"]
    assert data["waste_type"] in {"wet", "dry"}
    assert data["confidence"] is None
    assert data["mode"] == "simulation"
    assert data["analysis_mode"] == "simulation"
    assert data["metadata"]["mode"] == "simulation"
    assert data["metadata"]["engine"] == "mock-engine"
    assert data["metadata"]["image"]["detected_format"] == detected
    assert data["model"]["status"] == "not_deployed"
    assert data["model"]["version"] is None
    assert data["processing"]["recommendation"] in ALLOWED_RECOMMENDATIONS
    assert data["recommendation_type"] == data["processing"]["recommendation"]
    assert data["explanation"] == data["processing"]["description"]
    assert isinstance(data["processing"]["steps"], list)


def test_analyze_accepts_scan_metadata(client: TestClient) -> None:
    response = client.post(
        "/api/v1/analyze",
        files={"image": ("sample.png", make_image(), "image/png")},
        data={"scan_id": "12", "user_id": "3"},
    )

    assert response.status_code == 200
    assert response.json()["status"] == "simulated"


def test_analyze_result_is_deterministic(client: TestClient) -> None:
    image = make_image(color=(10, 20, 30))

    first = client.post(
        "/api/v1/analyze",
        files={"image": ("sample.png", image, "image/png")},
    ).json()
    second = client.post(
        "/api/v1/analyze",
        files={"image": ("sample.png", image, "image/png")},
    ).json()

    assert first["data"]["waste_slug"] == second["data"]["waste_slug"]
    assert first["data"]["confidence"] == second["data"]["confidence"] is None


def test_analyze_rejects_missing_image(client: TestClient) -> None:
    response = client.post("/api/v1/analyze")

    assert response.status_code == 422
    body = response.json()
    assert body["success"] is False
    assert body["error_code"] == "validation_error"


def test_analyze_rejects_empty_image(client: TestClient) -> None:
    response = client.post(
        "/api/v1/analyze",
        files={"image": ("empty.png", b"", "image/png")},
    )

    assert response.status_code == 422
    assert response.json()["error_code"] == "empty_image"


def test_analyze_rejects_unsupported_format(client: TestClient) -> None:
    response = client.post(
        "/api/v1/analyze",
        files={"image": ("sample.gif", make_image("GIF"), "image/gif")},
    )

    assert response.status_code == 415
    assert response.json()["error_code"] == "unsupported_image_format"


def test_analyze_rejects_invalid_image(client: TestClient) -> None:
    response = client.post(
        "/api/v1/analyze",
        files={"image": ("fake.jpg", b"this is not an image", "image/jpeg")},
    )

    assert response.status_code == 422
    assert response.json()["error_code"] == "invalid_image"


def test_analyze_rejects_oversized_image(client: TestClient) -> None:
    small_limit = replace(get_settings(), max_image_size_bytes=100)
    app.dependency_overrides[get_settings] = lambda: small_limit

    try:
        response = client.post(
            "/api/v1/analyze",
            files={"image": ("big.png", make_image(size=(64, 64)), "image/png")},
        )
    finally:
        app.dependency_overrides.pop(get_settings, None)

    assert response.status_code == 413
    assert response.json()["error_code"] == "image_too_large"


def test_unknown_route_uses_consistent_error_shape(client: TestClient) -> None:
    response = client.get("/api/v1/does-not-exist")

    assert response.status_code == 404
    body = response.json()
    assert body["success"] is False
    assert body["error_code"] == "http_error"
    assert body["detail"]
