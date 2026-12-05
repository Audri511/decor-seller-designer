# DECOR — Platform Ekosistem Interior & Furnishing (Modul Seller & Designer)

Repositori dan arsip kode sumber resmi untuk **Modul Penjual (Seller)** dan **Modul Desainer Interior (Designer)** pada aplikasi web **DECOR** (Laravel 12), disusun oleh **Audri Melina Muthi Katidjan** (Universitas Telkom, 2026) sebagai lampiran pendaftaran Hak Kekayaan Intelektual (HKI).

## Cakupan Modul
- **Autentikasi & Registrasi 3 Tahap:** Login, pemilihan peran, serta registrasi Seller & Designer dengan validasi menyeluruh.
- **Modul Penjual (Seller):** Dashboard, Manajemen Produk (CRUD), Pesanan, Komplain & Retur, Pesanan Proyek B2B (Tinjau Spesifikasi, Penawaran Harga, Diskusi & Sampel, Produksi 5 Tahap QC, Surat Jalan & Pencairan), Chat, Ulasan, Laporan Penjualan PDF, Voucher, Pengaturan Toko & Rekening, serta Pusat Bantuan.
- **Modul Desainer Interior (Designer):** Dashboard, Portofolio 360° (CRUD), Ruang Konsultasi & Penawaran RAB (termasuk batas revisi 3x & Invoice PDF), Mitra Produksi B2B (Katalog Workshop, Ajukan Proyek, Diskusi, Tinjau Penawaran & DP 50%, Pelacak Progres Produksi, BAST Digital), Chat, Ulasan Klien, Laporan Pendapatan PDF, Pengaturan Studio & Rekening, Notifikasi, serta Pusat Bantuan.

## Cara Menjalankan di Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi database MySQL pada file .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser (otomatis diarahkan ke halaman `/login`).
