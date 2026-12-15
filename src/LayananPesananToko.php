<?php

declare(strict_types=1);

namespace PboPertemuan13;

use PboPertemuan13\Contracts\Diskon;
use PboPertemuan13\Contracts\RepositoryPesananInterface;

class LayananPesananToko
{
    public function __construct(
        private RepositoryPesananInterface $repositoryPesanan,
        private Kasir $kasir
    ) {}

    /** @return array<string, mixed> */
    public function prosesTransaksi(string $namaPelanggan, float $totalBelanja, Diskon $diskon): array
    {
        $totalBayar = $this->kasir->bayar($totalBelanja, $diskon);

        $dataTransaksi = [
            'pelanggan' => $namaPelanggan,
            'total_awal' => $totalBelanja,
            'total_bayar' => $totalBayar,
        ];

        $this->repositoryPesanan->simpan($dataTransaksi);

        return $dataTransaksi;
    }

    public function hitungRataRataPendapatan(): float
    {
        $semua = $this->repositoryPesanan->ambilSemua();
        if ($semua === []) {
            return 0.0;
        }

        $nominal = array_map(
            static fn(array $item): float => (float) ($item['total_bayar'] ?? 0.0),
            $semua
        );

        return array_sum($nominal) / count($nominal);
    }
}
