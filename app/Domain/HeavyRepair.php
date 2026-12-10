<?php

namespace App\Domain;

class HeavyRepair extends ServiceOrder
{
    private float $diagnosticFee;

    public function __construct(string $orderCode, string $vehicleType, float $baseCost, float $diagnosticFee = 50000)
    {
        parent::__construct($orderCode, $vehicleType, $baseCost);
        $this->diagnosticFee = $diagnosticFee;
    }

    public function getServiceCategory(): string
    {
        return 'Perbaikan Berat (Heavy Repair)';
    }

    public function calculateServiceFee(): float
    {
        $complexityMultiplier = $this->vehicleType === 'mobil' ? 1.15 : 1.05;
        return ($this->baseCost * $complexityMultiplier) + $this->diagnosticFee;
    }

    public function getWarrantyDays(): int
    {
        return 30;
    }

    public function getWarrantyTerms(): string
    {
        return 'Garansi perbaikan berat & turun mesin 30 hari penuh di Silmy Garage.';
    }
}
