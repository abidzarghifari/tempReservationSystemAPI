# 🚀 ReservationSystemAPI

Aplikasi ini dikembangkan sebagai *backend* untuk sistem reservasi penginapan sederhana. Saat ini, proyek masih dalam tahap pengembangan aktif dan terbuka untuk berbagai peningkatan ke depannya. 

Meski begitu, API yang tersedia sudah siap digunakan sebagai *starter server* dasar yang bisa Anda integrasikan dengan *frontend* kustom sendiri maupun menggunakan *frontend* contoh yang telah disediakan.

---

## ✨ Fitur Utama

* **Autentikasi & Multi-Aktor:** Sistem login dan register yang mendukung 3 level hak akses (**Tamu**, **Admin**, dan **Owner**).
* **Manajemen Profil:** Pengelolaan data pribadi bagi setiap pengguna.
* **Manajemen Kamar:** Pengelolaan data ketersediaan, tipe, dan detail kamar penginapan.
* **Manajemen Reservasi:** Alur pemesanan kamar oleh pengguna.
* **Manajemen Pengguna:** Modul khusus untuk pengelolaan data Admin dan Tamu.

## 🛠️ Teknologi yang Digunakan

* **Framework:** Laravel 12
* **Payment Gateway:** Midtrans (Integration Ready)

## 📋 Prasyarat Sistem

Sebelum menjalankan proyek ini, pastikan lingkungan pengembangan Anda memenuhi kriteria berikut:
* **PHP:** Versi 8.2 hingga 8.4
* **Composer:** Versi 2.x atau lebih baru
* **Database:** MySQL / PostgreSQL / SQLite sesuai preferensi Anda

## 💻 Cara Instalasi & Menjalankan Proyek

Ikuti langkah-langkah berikut untuk memasang proyek ini di lingkungan lokal Anda:

### 1. Clone Repositori

```bash
git clone https://github.com/abidzarghifari/tempReservationSystemAPI.git
cd nama-repositori
```

### 2. install dependensi

Jalankan perintah berikut untuk menginstal semua package vendor yang dibutuhkan oleh aplikasi:

```bash
composer install
```

## 3. konfigurasi file env termasuk:

Salin file .env.example menjadi .env, kemudian buka file tersebut untuk menyesuaikan konfigurasi database Anda dan pastikan variabel berikut sudah terisi:

MIDTRANS_SERVER_KEY=your-midtrans-server-key
MIDTRANS_CLIENT_KEY=your-midtrans-client-key
MIDTRANS_IS_PRODUCTION=false
FRONTEND_URL=http://localhost:3000

(contoh)

### 4. Application Key:

buat application key baru dengan perintah:

```bash
php artisan key:generate
```

### 5. migrasi database:

Jalankan migrasi untuk membuat seluruh tabel di database Anda:

```bash
php artisan migrate
```

### 6. linking storage:

Hubungkan folder storage lokal ke folder publik agar aset gambar/file dapat diakses:

```bash
php artisan storage:link
```

### 7. jalankan server:

Nyalakan server lokal Laravel Anda dengan perintah:

```bash
php artisan serve
```


## Aplication Endpoint

![Ilustrasi](https://Untitled-2025-09-26-1920.png)

