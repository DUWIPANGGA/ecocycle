<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class MlServiceUnavailableException extends RuntimeException
{
    public function __construct(string $message = 'ML Service sedang tidak tersedia.', ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
