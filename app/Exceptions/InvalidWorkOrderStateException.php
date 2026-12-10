<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidWorkOrderStateException extends RuntimeException
{
    public function __construct(string $message = 'Perubahan status nota servis tidak valid.')
    {
        parent::__construct($message);
    }
}
