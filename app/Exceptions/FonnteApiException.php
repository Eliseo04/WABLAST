<?php

namespace App\Exceptions;

use Exception;

class FonnteApiException extends Exception
{
    /**
     * Data tambahan dari response Fonnte (jika ada), berguna untuk logging.
     */
    protected array $context;

    public function __construct(string $message, array $context = [], ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->context = $context;
    }

    public function context(): array
    {
        return $this->context;
    }
}