<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Contracts/Diskon.php';
require_once __DIR__ . '/src/Contracts/RepositoryPesananInterface.php';
require_once __DIR__ . '/src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/src/Discounts/DiskonMember.php';
require_once __DIR__ . '/src/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/src/Kasir.php';
require_once __DIR__ . '/src/LayananPesananToko.php';

use PboPertemuan13\Contracts\RepositoryPesananInterface;
use PboPertemuan13\Discounts\DiskonMember;
use PboPertemuan13\Discounts\DiskonPelajar;
use PboPertemuan13\Discounts\TanpaDiskon;
use PboPertemuan13\Kasir;
use PboPertemuan13\LayananPesananToko;

// Implementasi repository memori untuk demo/pengujian (DIP)
$repoMemori = new class implements RepositoryPesananInterface {
    /** @var array<int, array<string, mixed>> */
    private array $items = [];

    public function simpan(array $dataPesanan): bool
    {
        $this->items[] = $dataPesanan;
        return true;
    }

    public function ambilSemua(): array
    {
        return $this->items;
    }
};

$kasir = new Kasir();
echo "Bayar pelajar (100000): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo "Bayar member (100000): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo "Bayar tanpa diskon (100000): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;

$layanan = new LayananPesananToko($repoMemori, $kasir);
$layanan->prosesTransaksi('Budi', 100000, new DiskonPelajar());
$layanan->prosesTransaksi('Sari', 100000, new DiskonMember());

echo "Rata-rata pendapatan: " . $layanan->hitungRataRataPendapatan() . PHP_EOL;
