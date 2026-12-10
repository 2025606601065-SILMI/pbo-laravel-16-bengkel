<?php

namespace App\Domain;

class PeriodicMaintenance extends ServiceOrder
{
    public function getServiceCategory(): string
    {
        return 'Servis Berkala (Periodic Maintenance)';
    }

    public function calculateServiceFee(): float
    {
        $adminFee = $this->vehicleType === 'mobil' ? 25000 : 10000;
        return $this->baseCost + $adminFee;
    }

    public function getWarrantyDays(): int
    {
        return 14;
    }

    public function getWarrantyTerms(): string
    {
        return 'Garansi servis berkala 14 hari atau 500 KM setelah pengerjaan.';
    }
}
