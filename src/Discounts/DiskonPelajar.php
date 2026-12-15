<?php

declare(strict_types=1);

namespace PboPertemuan13\Discounts;

use PboPertemuan13\Contracts\Diskon;

class DiskonPelajar implements Diskon
{
    private const FAKTOR_BAYAR = 0.9; // Diskon 10% -> bayar 90%

    public function hitung(float $total): float
    {
        return max(0.0, $total * self::FAKTOR_BAYAR);
    }
}
