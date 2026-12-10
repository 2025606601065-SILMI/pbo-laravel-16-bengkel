<?php

namespace App\Domain\Vehicle;

class MotorcycleServiceSchedule extends AbstractServiceSchedule
{
    public function getIntervalKm(): int
    {
        return 2000;
    }

    public function getVehicleTypeLabel(): string
    {
        return 'Motor';
    }

    public function getRecommendedChecklist(): array
    {
        return [
            'Ganti oli mesin setiap 2.000 KM',
            'Cek kampas rem depan & belakang',
            'Periksa tekanan ban, rantai/CVT, dan busi',
        ];
    }
}
