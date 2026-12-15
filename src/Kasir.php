<?php

declare(strict_types=1);

namespace PboPertemuan13;

use PboPertemuan13\Contracts\Diskon;

class Kasir
{
    public function bayar(float $total, Diskon $diskon): float
    {
        $totalAman = max(0.0, $total);
        return $diskon->hitung($totalAman);
    }
}
