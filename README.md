# Lab Sheet Pertemuan 13 — Prinsip SOLID dan Clean Code (PHP 8)

- **Nama:** Rahmansyah
- **NIM:** 24.24.032255
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Ringkasan Refactoring
1. **OCP (Open/Closed Principle):** Strategi diskon (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`) mengimplementasikan interface `Diskon` sehingga penambahan jenis diskon baru tidak mengubah kode `Kasir::bayar()`.
2. **DIP & Dependency Injection:** `Kasir::bayar(float $total, Diskon $diskon)` bergantung pada abstraksi `Diskon`, sedangkan `LayananPesananToko` menerima `RepositoryPesananInterface` dan `Kasir` melalui constructor.
3. **Clean Code:** Menghindari magic number dengan konstanta yang jelas dan menjaga tanggung jawab tiap file/class tetap terpisah.
   
