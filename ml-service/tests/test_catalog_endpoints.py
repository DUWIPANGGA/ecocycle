from __future__ import annotations

from fastapi.testclient import TestClient


def test_list_categories(client: TestClient) -> None:
    response = client.get("/api/v1/categories")

    assert response.status_code == 200
    body = response.json()
    assert body["success"] is True
    assert body["meta"]["total_categories"] == 2
    assert body["meta"]["total_types"] >= 10

    categories = body["data"]
    assert {category["code"] for category in categories} == {"organic", "inorganic"}
    assert {category["type"] for category in categories} == {"wet", "dry"}

    for category in categories:
        assert category["types"]
        for waste_type in category["types"]:
            assert waste_type["category"] == category["code"]
            assert waste_type["waste_type"] == category["type"]


def test_list_recommendations(client: TestClient) -> None:
    response = client.get("/api/v1/recommendations")

    assert response.status_code == 200
    body = response.json()
    recommendations = {item["type"]: item for item in body["data"]}

    assert set(recommendations) == {
        "fertilizer",
        "animal_feed",
        "recycling",
        "other",
        "not_suitable",
    }
    assert "kulit-pisang" in recommendations["fertilizer"]["applicable_waste_slugs"]
    assert "botol-plastik-pet" in recommendations["recycling"]["applicable_waste_slugs"]
    assert "nasi-basi" in recommendations["animal_feed"]["applicable_waste_slugs"]


def test_model_status_is_not_deployed(client: TestClient) -> None:
    response = client.get("/api/v1/model/status")

    assert response.status_code == 200
    body = response.json()
    assert body["success"] is True
    assert body["status"] == "not_deployed"
    assert body["data"]["status"] == "not_deployed"
    assert body["data"]["version"] is None
