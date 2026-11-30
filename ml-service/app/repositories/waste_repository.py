from __future__ import annotations

import json
from pathlib import Path

from app.core.exceptions import ConfigurationError
from app.schemas.waste import WasteCategoryInfo, WasteTypeInfo


class WasteCatalogRepository:
    """Loads the configurable waste catalog from JSON."""

    def __init__(self, data_path: Path | None = None) -> None:
        self._path = data_path or Path(__file__).resolve().parents[1] / "data" / "waste_categories.json"
        self._categories: list[WasteCategoryInfo] = []
        self._types: list[WasteTypeInfo] = []
        self._types_by_slug: dict[str, WasteTypeInfo] = {}
        self._load()

    def _load(self) -> None:
        try:
            payload = json.loads(self._path.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError) as exc:
            raise ConfigurationError(f"Katalog sampah tidak dapat dibaca: {exc}") from exc

        categories = payload.get("categories")
        if not isinstance(categories, list) or not categories:
            raise ConfigurationError("Katalog sampah harus memiliki minimal satu kategori.")

        for raw_category in categories:
            try:
                types = [
                    WasteTypeInfo(
                        name=raw_type["name"],
                        slug=raw_type["slug"],
                        description=raw_type.get("description", ""),
                        category=raw_category["code"],
                        category_name=raw_category["name"],
                        category_slug=raw_category["slug"],
                        waste_type=raw_category["type"],
                    )
                    for raw_type in raw_category.get("types", [])
                ]
                category = WasteCategoryInfo(
                    code=raw_category["code"],
                    name=raw_category["name"],
                    slug=raw_category["slug"],
                    type=raw_category["type"],
                    description=raw_category.get("description", ""),
                    types=types,
                )
            except (KeyError, TypeError, ValueError) as exc:
                raise ConfigurationError(f"Format katalog sampah tidak valid: {exc}") from exc

            if not category.types:
                raise ConfigurationError(f"Kategori {category.code} tidak memiliki jenis sampah.")

            self._categories.append(category)
            for waste_type in category.types:
                if waste_type.slug in self._types_by_slug:
                    raise ConfigurationError(f"Slug sampah duplikat: {waste_type.slug}")
                self._types.append(waste_type)
                self._types_by_slug[waste_type.slug] = waste_type

    @property
    def categories(self) -> list[WasteCategoryInfo]:
        return self._categories

    @property
    def types(self) -> list[WasteTypeInfo]:
        return self._types

    def find_type(self, slug: str) -> WasteTypeInfo | None:
        return self._types_by_slug.get(slug)
