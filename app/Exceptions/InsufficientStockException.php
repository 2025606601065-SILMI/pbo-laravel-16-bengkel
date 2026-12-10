<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        private readonly string $itemName,
        private readonly int $availableStock,
        private readonly int $requestedQuantity
    ) {
        parent::__construct(
            "Stok {$itemName} tidak cukup (tersedia {$availableStock}, diminta {$requestedQuantity})."
        );
    }

    public function getItemName(): string
    {
        return $this->itemName;
    }

    public function getAvailableStock(): int
    {
        return $this->availableStock;
    }

    public function getRequestedQuantity(): int
    {
        return $this->requestedQuantity;
    }
}
