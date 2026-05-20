# CokroTani: Sistem Monitoring & Keputusan Distribusi Pupuk Jawa Timur

[![Laravel Version](https://img.shields.io/badge/Laravel-11.0-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.2-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**CokroTani** adalah platform Sistem Pendukung Keputusan (SPK) dan monitoring distribusi pupuk bersubsidi (Urea & NPK) di Provinsi Jawa Timur. Platform ini dirancang untuk memfasilitasi kolaborasi antara Dinas Pertanian Provinsi Jawa Timur dengan 38 Dinas Pertanian Kabupaten/Kota dalam memantau produktivitas pangan (Padi, Jagung, Kedelai) serta menentukan prioritas wilayah penerima alokasi pupuk tambahan menggunakan integrasi metode **AHP (Analytic Hierarchy Process)** dan **TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)**.

---

## 🚀 Fitur Utama

1. **Sistem Pendukung Keputusan (SPK) Terintegrasi**:
   - Menggunakan **AHP** untuk perhitungan bobot kriteria secara fleksibel.
   - Menggunakan **TOPSIS** untuk menentukan peringkat kabupaten/kota penerima prioritas alokasi pupuk tambahan berdasarkan kedekatan solusi ideal.
   - Menyediakan fitur simulasi perhitungan independen maupun kalkulasi data real.
2. **Peta GIS Interaktif (Geographic Information System)**:
   - Visualisasi sebaran hasil panen komoditas di Jawa Timur berbasis peta spasial menggunakan **Leaflet.js** dan **OpenStreetMap**.
   - Dilengkapi grafik interaktif **Chart.js** untuk analisis visual Top 5 kabupaten/kota dengan produksi pangan tertinggi.
3. **Manajemen Pengguna Multi-Role**:
   - **Admin Provinsi**: Mengelola persetujuan akun, menginput alokasi pupuk awal, mengelola bobot kriteria AHP, dan mengevaluasi ranking akhir.
   - **Admin Wilayah**: Menginput luas lahan, total produksi panen komoditas pangan, serta mencatat realisasi penyerapan pupuk di masing-masing kabupaten/kota.
4. **Artikel & Edukasi Tani**:
   - Sistem manajemen artikel/blog terintegrasi bagi admin provinsi untuk menyebarkan berita, teknologi pertanian, dan kebijakan subsidi terbaru.

---

## 🛠️ Stack Teknologi

- **Backend**: Laravel 11.0 (PHP >= 8.2)
- **Frontend & Styling**: Tailwind CSS, Alpine.js
- **Autentikasi**: Laravel Breeze
- **Database**: MySQL / SQLite (mendukung transaksi database relasional)
- **Pustaka Tambahan**:
  - **Leaflet.js** & **OpenStreetMap** (GIS)
  - **Chart.js** (Visualisasi data produksi)
  - **SweetAlert2** (Pop-up notifikasi dinamis)

---

## ⚙️ Petunjuk Instalasi & Menjalankan Proyek

Ikuti langkah-langkah berikut untuk menjalankan proyek CokroTani di lingkungan lokal Anda:

### 1. Prasyarat (Prerequisites)
Pastikan komputer Anda sudah terinstal:
- PHP >= 8.2
- Composer
- Node.js & NPM
- Database Server (MySQL/MariaDB, atau SQLite jika menggunakan bawaan)

### 2. Kloning Proyek & Instal Dependensi
```bash
# Masuk ke direktori proyek
cd cokro-tani

# Instal dependensi PHP
composer install

# Instal dependensi Javascript/CSS
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin berkas `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka berkas `.env` lalu sesuaikan konfigurasi database Anda. Jika menggunakan SQLite (bawaan default di konfigurasi):
```env
DB_CONNECTION=sqlite
```
*(Catatan: Jika menggunakan SQLite, pastikan untuk membuat berkas kosong database/database.sqlite terlebih dahulu jika belum ada)*

### 4. Setup Aplikasi & Migrasi Database
Jalankan perintah berikut untuk menginisialisasi kunci aplikasi, melakukan migrasi struktur tabel, dan mengisi data sampel awal (seeders):
```bash
# Generate key aplikasi
php artisan key:generate

# Migrasi tabel sekaligus seeder data sampel wilayah, user, dan hasil panen
php artisan migrate --seed
```

### 5. Jalankan Server Pengembangan
Jalankan server backend Laravel dan compiler aset frontend secara paralel:
```bash
# Menjalankan server backend
php artisan serve

# Menjalankan build aset frontend (Tailwind & Alpine)
npm run dev
```
Akses aplikasi melalui peramban web di alamat `http://127.0.0.1:8000`.

---

## 🔐 Akun Akses Default (Data Sampel)

Gunakan kredensial berikut untuk masuk ke dashboard sistem setelah melakukan seeding:

| Peran (Role) | Email | Password | Wilayah Terkait |
| --- | --- | --- | --- |
| **Admin Provinsi** | `admin@gmail.com` | `password123` | Tingkat Provinsi (Jawa Timur) |
| **Admin Wilayah** | `admin@pasuruan.go.id` | `password123` | Kota Pasuruan |
| **Admin Wilayah** | `admin@lamongan.go.id` | `password123` | Kabupaten Lamongan |

---

## 📄 Lisensi

Proyek CokroTani ini bersifat open-source di bawah lisensi [MIT License](LICENSE).
