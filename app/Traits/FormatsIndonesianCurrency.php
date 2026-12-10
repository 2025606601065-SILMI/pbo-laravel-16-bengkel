<?php

namespace App\Traits;

trait FormatsIndonesianCurrency
{
    public function formatRupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public function formatNumberId(int|float $number): string
    {
        return number_format((float) $number, 0, ',', '.');
    }
}
