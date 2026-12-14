# UAS Pemrograman Web 2 – Sistem Pemesanan Makanan

Nama : Iqbal Nurrahman Nashrullah
NIM  : 701250007

Aplikasi web PHP (OOP) untuk memesan makanan/minuman: input pesanan, hitung diskon & biaya tambahan, tampilkan rincian.

## Cara menjalankan
1. Pasang XAMPP / PHP 8+.
2. Salin folder ke `htdocs` lalu buka `http://localhost/UAS-PemrogramanWeb-Iqbal-701250007/`
   atau jalankan `php -S localhost:8000` di dalam folder lalu buka `http://localhost:8000`.

## Struktur
- `index.php` – form input, validasi, output
- `src/MenuItem.php` – class menu
- `src/ItemPesanan.php` – class baris pesanan
- `src/Pesanan.php` – class pesanan & perhitungan
