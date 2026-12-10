<?php

namespace App\Domain\Vehicle;

class CarServiceSchedule extends AbstractServiceSchedule
{
    public function getIntervalKm(): int
    {
        return 5000;
    }

    public function getVehicleTypeLabel(): string
    {
        return 'Mobil';
    }

    public function getRecommendedChecklist(): array
    {
        return [
            'Ganti oli mesin & filter oli setiap 5.000 KM',
            'Periksa minyak rem, air radiator, dan aki',
            'Cek tekanan ban, spooring, dan sistem kelistrikan',
        ];
    }
}
