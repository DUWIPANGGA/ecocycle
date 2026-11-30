from __future__ import annotations

from io import BytesIO
from pathlib import Path

from PIL import Image, UnidentifiedImageError

from app.core.config import Settings, get_settings
from app.core.exceptions import (
    EmptyImageError,
    ImageTooLargeError,
    ImageValidationError,
    UnsupportedImageFormatError,
)
from app.schemas.waste import ImageMetadata


class ImageService:
    """Validates uploaded images and prepares metadata for the AI pipeline."""

    SUPPORTED_FORMATS = {
        "JPEG": "jpeg",
        "PNG": "png",
        "WEBP": "webp",
    }

    def __init__(self, settings: Settings | None = None) -> None:
        self._settings = settings or get_settings()

    @property
    def max_bytes(self) -> int:
        return self._settings.max_image_size_bytes

    def inspect(
        self,
        content: bytes,
        *,
        filename: str | None = None,
        declared_content_type: str | None = None,
    ) -> ImageMetadata:
        if not content:
            raise EmptyImageError("File gambar tidak boleh kosong.")

        if len(content) > self._settings.max_image_size_bytes:
            limit_mb = self._settings.max_image_size_bytes // (1024 * 1024)
            raise ImageTooLargeError(
                f"Ukuran gambar melebihi batas maksimum {limit_mb} MB."
            )

        try:
            with Image.open(BytesIO(content)) as image:
                detected_format = (image.format or "").upper()
                width, height = image.size

                if detected_format not in self.SUPPORTED_FORMATS:
                    raise UnsupportedImageFormatError(
                        "Format gambar tidak didukung. Gunakan JPEG, JPG, PNG, atau WEBP."
                    )

                if width < 1 or height < 1:
                    raise ImageValidationError("Dimensi gambar tidak valid.")

                if width * height > self._settings.max_image_pixels:
                    raise ImageTooLargeError("Resolusi gambar terlalu besar.")

                image.verify()
        except (UnsupportedImageFormatError, ImageValidationError, ImageTooLargeError):
            raise
        except UnidentifiedImageError as exc:
            raise ImageValidationError("File yang diunggah bukan gambar yang valid.") from exc
        except (OSError, ValueError) as exc:
            raise ImageValidationError("Gambar rusak atau tidak dapat dibaca.") from exc

        safe_filename = Path(filename).name if filename else None

        return ImageMetadata(
            filename=safe_filename,
            declared_content_type=declared_content_type,
            detected_format=detected_format.lower(),
            width=width,
            height=height,
            size_bytes=len(content),
        )
