<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class MlAnalysisFailedException extends RuntimeException
{
    public function __construct(string $message = 'Analisis sampah gagal diproses.', ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
