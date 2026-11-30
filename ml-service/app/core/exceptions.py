from __future__ import annotations


class MLServiceError(Exception):
    """Base exception for expected ML service failures."""

    status_code: int = 500
    error_code: str = "ml_service_error"

    def __init__(self, message: str, *, error_code: str | None = None) -> None:
        super().__init__(message)
        self.message = message
        if error_code is not None:
            self.error_code = error_code


class ImageValidationError(MLServiceError):
    status_code = 422
    error_code = "invalid_image"


class UnsupportedImageFormatError(MLServiceError):
    status_code = 415
    error_code = "unsupported_image_format"


class ImageTooLargeError(MLServiceError):
    status_code = 413
    error_code = "image_too_large"


class EmptyImageError(MLServiceError):
    status_code = 422
    error_code = "empty_image"


class ModelNotDeployedError(MLServiceError):
    status_code = 503
    error_code = "model_not_deployed"


class ConfigurationError(MLServiceError):
    status_code = 500
    error_code = "configuration_error"
