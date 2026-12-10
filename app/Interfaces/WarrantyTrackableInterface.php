<?php

namespace App\Interfaces;

interface WarrantyTrackableInterface
{
    public function getWarrantyDays(): int;
    public function isUnderWarranty(string $serviceDate): bool;
    public function getWarrantyTerms(): string;
}
