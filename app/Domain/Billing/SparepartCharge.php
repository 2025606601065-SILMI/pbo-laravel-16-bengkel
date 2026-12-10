<?php

namespace App\Domain\Billing;

use App\Exceptions\InsufficientStockException;
use InvalidArgumentException;

class SparepartCharge extends AbstractChargeItem
{
    private int $buyPrice;
    private int $availableStock;

    public function __construct(
        int $itemId,
        string $name,
        int $unitPrice,
        int $quantity,
        int $buyPrice = 0,
        int $availableStock = 0
    ) {
        parent::__construct($itemId, $name, $unitPrice, $quantity);
        $this->setBuyPrice($buyPrice);
        $this->setAvailableStock($availableStock);
    }

    public function getBuyPrice(): int
    {
        return $this->buyPrice;
    }

    public function setBuyPrice(int $buyPrice): void
    {
        if ($buyPrice < 0) {
            throw new InvalidArgumentException('Harga modal tidak boleh negatif.');
        }

        $this->buyPrice = $buyPrice;
    }

    public function getAvailableStock(): int
    {
        return $this->availableStock;
    }

    public function setAvailableStock(int $availableStock): void
    {
        if ($availableStock < 0) {
            throw new InvalidArgumentException('Stok tersedia tidak boleh negatif.');
        }

        $this->availableStock = $availableStock;
    }

    public function requiresStockDeduction(): bool
    {
        return true;
    }

    public function getCategoryLabel(): string
    {
        return 'Sparepart';
    }

    public function calculateProfit(): int
    {
        return ($this->getUnitPrice() - $this->buyPrice) * $this->getQuantity();
    }

    public function validateAvailability(): void
    {
        if ($this->availableStock < $this->getQuantity()) {
            throw new InsufficientStockException(
                $this->name,
                $this->availableStock,
                $this->getQuantity()
            );
        }
    }
}
