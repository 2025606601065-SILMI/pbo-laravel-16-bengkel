<?php

namespace App\Domain\Billing;

use App\Traits\FormatsIndonesianCurrency;
use InvalidArgumentException;

abstract class AbstractChargeItem
{
    use FormatsIndonesianCurrency;

    private int $itemId;
    private int $unitPrice;
    private int $quantity;
    protected string $name;

    public function __construct(int $itemId, string $name, int $unitPrice, int $quantity)
    {
        $this->itemId = $itemId;
        $this->name = trim($name);
        $this->setUnitPrice($unitPrice);
        $this->setQuantity($quantity);
    }

    public function getItemId(): int
    {
        return $this->itemId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUnitPrice(): int
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(int $unitPrice): void
    {
        if ($unitPrice < 0) {
            throw new InvalidArgumentException('Harga satuan tidak boleh bernilai negatif.');
        }

        $this->unitPrice = $unitPrice;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah item minimal harus 1.');
        }

        $this->quantity = $quantity;
    }

    public function calculateSubtotal(): int
    {
        return $this->unitPrice * $this->quantity;
    }

    public function getFormattedSubtotal(): string
    {
        return $this->formatRupiah($this->calculateSubtotal());
    }

    abstract public function requiresStockDeduction(): bool;

    abstract public function getCategoryLabel(): string;

    abstract public function calculateProfit(): int;

    abstract public function validateAvailability(): void;
}
