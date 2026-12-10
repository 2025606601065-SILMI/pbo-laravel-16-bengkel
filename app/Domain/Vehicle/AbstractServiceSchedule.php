<?php

namespace App\Domain\Vehicle;

use InvalidArgumentException;

abstract class AbstractServiceSchedule
{
    private int $currentOdometer;
    protected string $plateNumber;

    public function __construct(string $plateNumber, ?int $currentOdometer = 0)
    {
        $this->plateNumber = strtoupper(trim($plateNumber));
        $this->setCurrentOdometer($currentOdometer ?? 0);
    }

    public function getPlateNumber(): string
    {
        return $this->plateNumber;
    }

    public function getCurrentOdometer(): int
    {
        return $this->currentOdometer;
    }

    public function setCurrentOdometer(int $odometer): void
    {
        if ($odometer < 0) {
            throw new InvalidArgumentException('Nilai odometer KM tidak boleh negatif.');
        }

        $this->currentOdometer = $odometer;
    }

    public function calculateNextServiceKm(): int
    {
        return $this->currentOdometer + $this->getIntervalKm();
    }

    abstract public function getIntervalKm(): int;

    abstract public function getVehicleTypeLabel(): string;

    /**
     * @return array<int, string>
     */
    abstract public function getRecommendedChecklist(): array;
}
