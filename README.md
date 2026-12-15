# StokCerdas — Aplikasi Manajemen dan Prediksi Persediaan Barang Berbasis AI

**Project Akhir Praktikum Laravel**
- **Target Klien:** Pemilik toko kelontong, toko sembako, minimarket, dan UMKM.
- **Tech Stack:** Laravel 11 (PHP 8.2+), Tailwind CSS, Chart.js, SQLite / MySQL, dan Hybrid Machine Learning Forecasting Engine (`InventoryAIService`).

---

## 1. Fitur Utama Aplikasi

1. **Autentikasi Pengguna (Login, Register Toko, & Logout)**
   - Proteksi rute menggunakan middleware `auth` dan `guest`.
   - Dukungan multi-role (`owner` dan `staff`) serta nama unit usaha/toko.
2. **Dashboard Ringkasan & Visualisasi Grafik**
   - KPI Real-Time: Total Jenis SKU, Nilai Aset Persediaan, Jumlah Produk Stok Menipis, dan Estimasi Anggaran Restock AI.
   - Grafik Arus Barang Masuk vs Keluar (14 hari terakhir) dan Grafik Top Rekomendasi Restock AI.
3. **Operasi CRUD Lengkap (Konsep MVC)**
   - **Produk (`products`)**: Tambah, lihat detail & grafik 30 hari, ubah, hapus, filter kategori/status, dan pencarian SKU.
   - **Kategori Barang (`categories`)**: CRUD kategori produk sembako/minimarket.
   - **Data Supplier (`suppliers`)**: CRUD pemasok/grosir beserta kontak PIC & lead time pengiriman.
   - **Transaksi Barang Masuk & Keluar (`stock_transactions`)**: Pencatatan restock dan penjualan harian yang otomatis memperbarui jumlah stok produk secara atomik (`DB::transaction`) dan melatih ulang model AI.
4. **Sistem Notifikasi Stok Hampir Habis**
   - Lonceng peringatan otomatis pada navbar atas yang menampilkan produk di bawah batas minimum beserta saran kuantitas pembelian ulang.
5. **Pusat Prediksi & Restock Berbasis AI / Machine Learning (`ai_predictions`)**
   - Menganalisis deret waktu penjualan 30 hari terakhir menggunakan **Ordinary Least Squares (OLS) Linear Regression** + **Weighted Moving Average (WMA)**.
   - Menghitung **Safety Stock (95% Service Level)**, **Reorder Point (ROP)**, **Estimasi Hari Hingga Stok Habis**, dan **Rekomendasi Jumlah Pembelian Ulang**.
   - Dilengkapi **Simulator Skenario Musiman (What-If AI)** untuk mensimulasikan lonjakan permintaan (misalnya menjelang Ramadhan/Lebaran).

---

## 2. Cara Menjalankan Aplikasi di Komputer Lokal

### Prasyarat
- PHP >= 8.2 (Laragon / XAMPP / Herd / Linux/Mac PHP CLI)
- Composer

### Langkah Instalasi Cepat (SQLite — Tanpa Setup MySQL)
Database SQLite (`database/database.sqlite`) sudah tersedia dan terisi data simulasi 30 hari!
1. Masuk ke folder project:
   ```bash
   cd StokCerdas-Laravel
   ```
2. Install dependensi Laravel via Composer:
   ```bash
   composer install
   ```
3. Salin file environment (jika belum ada `.env`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Buka browser ke `http://127.0.0.1:8000` dan masuk dengan akun demo:
   - **Email:** `admin@stokcerdas.id`
   - **Password:** `password`

*(Catatan: Jika ingin mereset database dan mengisi ulang seeder dari awal, jalankan `php artisan migrate:fresh --seed`)*

### Opsi Menggunakan MySQL (XAMPP / Laragon)
1. Buat database baru bernama `stokcerdas_db` di phpMyAdmin, lalu import file `database/stokcerdas.sql` (atau jalankan migrasi).
2. Buka file `.env`, beri tanda `#` pada `DB_CONNECTION=sqlite`, dan aktifkan baris `DB_CONNECTION=mysql` beserta `DB_DATABASE=stokcerdas_db`.
3. Jalankan `php artisan serve`.

---

## 3. Struktur Database (6 Tabel Berelasi)

1. `users` — Data pemilik toko dan kasir.
2. `categories` — Kategori barang (`1:N` ke `products`).
3. `suppliers` — Pemasok barang (`1:N` ke `products`).
4. `products` — Master produk, harga modal/jual, stok, stok minimum, dan lead time (`1:N` ke `stock_transactions` & `ai_predictions`).
5. `stock_transactions` — Riwayat transaksi barang masuk (`in`) dan keluar (`out`).
6. `ai_predictions` — Hasil perhitungan prediksi permintaan harian/mingguan/bulanan, Safety Stock, Reorder Point, dan saran jumlah pembelian ulang.

---

## 4. Panduan Upload ke GitHub

```bash
git init
git add .
git commit -m "Initial commit: StokCerdas AI - Project Akhir Praktikum Laravel"
git branch -M main
git remote add origin https://github.com/USERNAME_ANDA/stokcerdas-laravel-ai.git
git push -u origin main
```
