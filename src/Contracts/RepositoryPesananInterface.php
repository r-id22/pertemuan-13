<?php

declare(strict_types=1);

namespace PboPertemuan13\Contracts;

interface RepositoryPesananInterface
{
    public function simpan(array $dataPesanan): bool;

    /** @return array<int, array<string, mixed>> */
    public function ambilSemua(): array;
}
