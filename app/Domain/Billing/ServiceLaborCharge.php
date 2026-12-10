<?php

namespace App\Domain\Billing;

class ServiceLaborCharge extends AbstractChargeItem
{
    public function requiresStockDeduction(): bool
    {
        return false;
    }

    public function getCategoryLabel(): string
    {
        return 'Jasa Servis';
    }

    public function calculateProfit(): int
    {
        return $this->calculateSubtotal();
    }

    public function validateAvailability(): void
    {
        // Jasa servis selalu tersedia tanpa batasan stok fisik
    }
}
