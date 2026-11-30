from __future__ import annotations

import os
from collections.abc import Iterator
from io import BytesIO

import pytest
from fastapi.testclient import TestClient
from PIL import Image

os.environ.setdefault("ML_ENGINE", "mock")

from app.main import app  # noqa: E402


@pytest.fixture()
def client() -> Iterator[TestClient]:
    with TestClient(app) as test_client:
        yield test_client
    app.dependency_overrides.clear()


def make_image(
    image_format: str = "PNG",
    size: tuple[int, int] = (32, 32),
    color: tuple[int, int, int] = (120, 180, 90),
) -> bytes:
    buffer = BytesIO()
    Image.new("RGB", size, color).save(buffer, format=image_format)
    return buffer.getvalue()
