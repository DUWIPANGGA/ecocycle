from __future__ import annotations

import json
from pathlib import Path
from typing import Any

from app.core.exceptions import ConfigurationError
from app.schemas.response import ProcessingInfo, RecommendationInfo
from app.schemas.waste import ClassificationPrediction

RECOMMENDATION_TYPES = (
    "fertilizer",
    "animal_feed",
    "recycling",
    "other",
    "not_suitable",
)


class ProcessingRuleRepository:
    """Loads rule-based processing recommendations from JSON."""

    def __init__(self, data_path: Path | None = None) -> None:
        self._path = data_path or Path(__file__).resolve().parents[1] / "data" / "processing_rules.json"
        self._recommendations: dict[str, dict[str, str]] = {}
        self._rules_by_slug: dict[str, dict[str, Any]] = {}
        self._fallbacks: dict[str, dict[str, Any]] = {}
        self._load()

    def _load(self) -> None:
        try:
            payload = json.loads(self._path.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError) as exc:
            raise ConfigurationError(f"Aturan pengolahan tidak dapat dibaca: {exc}") from exc

        recommendations = payload.get("recommendations")
        if not isinstance(recommendations, dict):
            raise ConfigurationError("Bagian recommendations pada aturan pengolahan tidak valid.")

        for key in RECOMMENDATION_TYPES:
            definition = recommendations.get(key)
            if not isinstance(definition, dict):
                raise ConfigurationError(f"Definisi rekomendasi '{key}' tidak ditemukan.")
            self._recommendations[key] = {
                "label": str(definition.get("label", key)),
                "title": str(definition.get("title", key)),
                "description": str(definition.get("description", "")),
            }

        rules = payload.get("rules")
        if not isinstance(rules, list):
            raise ConfigurationError("Bagian rules pada aturan pengolahan tidak valid.")

        for rule in rules:
            if not isinstance(rule, dict):
                raise ConfigurationError("Setiap rule pengolahan harus berupa objek.")
            self._validate_rule(rule)
            for slug in rule.get("waste_slugs", []):
                if slug in self._rules_by_slug:
                    raise ConfigurationError(f"Rule untuk sampah '{slug}' duplikat.")
                self._rules_by_slug[slug] = rule

        fallbacks = payload.get("fallbacks")
        if not isinstance(fallbacks, dict):
            raise ConfigurationError("Bagian fallbacks pada aturan pengolahan tidak valid.")
        for key, rule in fallbacks.items():
            if not isinstance(rule, dict):
                raise ConfigurationError(f"Fallback '{key}' tidak valid.")
            self._validate_rule(rule)
            self._fallbacks[key] = rule

    def _validate_rule(self, rule: dict[str, Any]) -> None:
        recommendation = rule.get("recommendation")
        if recommendation not in RECOMMENDATION_TYPES:
            raise ConfigurationError(f"Tipe rekomendasi tidak dikenal: {recommendation}")
        if not isinstance(rule.get("steps"), list):
            raise ConfigurationError("Setiap rule wajib memiliki daftar steps.")
        if not isinstance(rule.get("safety_warning", []), list):
            raise ConfigurationError("safety_warning harus berupa daftar.")

    def recommend(self, prediction: ClassificationPrediction) -> ProcessingInfo:
        rule = self._rules_by_slug.get(prediction.waste_slug)
        if rule is None:
            rule = self._fallbacks.get(prediction.waste_type, self._fallbacks["unknown"])

        alternatives = rule.get("alternatives", [])
        return ProcessingInfo(
            recommendation=str(rule["recommendation"]),
            alternatives=[
                str(item) for item in alternatives if str(item) in RECOMMENDATION_TYPES
            ],
            is_suitable=bool(rule.get("is_suitable", rule["recommendation"] != "not_suitable")),
            title=str(rule.get("title") or self._recommendations[rule["recommendation"]]["title"]),
            description=str(
                rule.get("description")
                or self._recommendations[rule["recommendation"]]["description"]
            ),
            steps=[str(step) for step in rule.get("steps", [])],
            safety_warning=[str(item) for item in rule.get("safety_warning", [])],
        )

    def list_recommendations(self) -> list[RecommendationInfo]:
        slugs_by_recommendation: dict[str, list[str]] = {
            key: [] for key in RECOMMENDATION_TYPES
        }
        for slug, rule in self._rules_by_slug.items():
            slugs_by_recommendation[str(rule["recommendation"])].append(slug)

        return [
            RecommendationInfo(
                type=key,
                label=definition["label"],
                title=definition["title"],
                description=definition["description"],
                applicable_waste_slugs=sorted(slugs_by_recommendation[key]),
            )
            for key, definition in self._recommendations.items()
        ]
