<?php

namespace App\Domain;

use App\Interfaces\WarrantyTrackableInterface;
use Carbon\Carbon;

abstract class ServiceOrder implements WarrantyTrackableInterface
{
    protected string $orderCode;
    protected string $vehicleType;
    protected float $baseCost;

    public function __construct(string $orderCode, string $vehicleType, float $baseCost)
    {
        $this->orderCode = $orderCode;
        $this->vehicleType = $vehicleType;
        $this->baseCost = $baseCost;
    }

    public function getOrderCode(): string
    {
        return $this->orderCode;
    }

    public function getBaseCost(): float
    {
        return $this->baseCost;
    }

    public function isUnderWarranty(string $serviceDate): bool
    {
        $expiry = Carbon::parse($serviceDate)->addDays($this->getWarrantyDays());
        return Carbon::now()->lte($expiry);
    }

    abstract public function getServiceCategory(): string;
    abstract public function calculateServiceFee(): float;
}
