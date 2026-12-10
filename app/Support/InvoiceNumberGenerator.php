<?php

namespace App\Support;

use Illuminate\Support\Str;

final class InvoiceNumberGenerator
{
    public const PREFIX = 'WO';

    private function __construct()
    {
        // Utility class tidak diinstansiasi langsung
    }

    public static function generate(?string $dateCode = null): string
    {
        $date = $dateCode ?? now()->format('ymd');
        $randomSuffix = Str::upper(Str::random(6));

        return self::PREFIX . '-' . $date . '-' . $randomSuffix;
    }

    public static function isValidFormat(string $invoiceNo): bool
    {
        return (bool) preg_match('/^WO-\d{6}-[A-Z0-9]{6}$/', $invoiceNo);
    }
}
