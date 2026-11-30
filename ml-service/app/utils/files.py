from __future__ import annotations

from fastapi import UploadFile

from app.core.exceptions import EmptyImageError, ImageTooLargeError


async def read_upload_limited(upload: UploadFile, max_bytes: int) -> bytes:
    """Read an upload without loading more than max_bytes + 1 into memory."""

    content = await upload.read(max_bytes + 1)
    if not content:
        raise EmptyImageError("File gambar tidak boleh kosong.")
    if len(content) > max_bytes:
        raise ImageTooLargeError(
            f"Ukuran gambar melebihi batas maksimum {max_bytes // (1024 * 1024)} MB."
        )
    return content
