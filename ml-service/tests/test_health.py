from __future__ import annotations

from fastapi.testclient import TestClient


def test_health_check(client: TestClient) -> None:
    response = client.get("/api/v1/health")

    assert response.status_code == 200
    body = response.json()
    assert body["success"] is True
    assert body["status"] == "ok"
    assert body["data"]["model_status"] == "not_deployed"
    assert body["data"]["model_deployed"] is False
    assert body["data"]["engine"] == "mock-engine"


def test_non_versioned_health_alias(client: TestClient) -> None:
    response = client.get("/health")

    assert response.status_code == 200
    assert response.json()["success"] is True


def test_root_metadata(client: TestClient) -> None:
    response = client.get("/")

    assert response.status_code == 200
    assert response.json()["model_status"] == "not_deployed"
    assert response.json()["api_prefix"] == "/api/v1"
