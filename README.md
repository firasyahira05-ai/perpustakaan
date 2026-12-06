Sistem data buku perpustakaan berbasis *Laravel* dan *MySQL*. Pengguna dapat mencatat, menampilkan, mencari, dan mengatur koleksi buku.

---

## Fitur Utama

- *Autentikasi*: Daftar akun baru, login, dan logout.
- *Pengelolaan Data Buku*: Tambah, tampil, edit, dan hapus buku.
  - Data buku: judul, pengarang, penerbit, tahun terbit, kategori, dan jumlah stok.
- *Pencarian*: Cari buku berdasarkan judul atau pengarang.
- *Ringkasan*: Jumlah judul buku, total eksemplar, dan jumlah kategori.
- *Validasi Input*: Semua isian form divalidasi di sisi server.

---

## Cara Menjalankan Program

### Prasyarat

- *PHP* versi >= 8.2 (misalnya dari XAMPP)
- *MySQL / MariaDB* (melalui XAMPP)
- *Composer*

### Langkah 1: Unduh Proyek

bash
git clone https://github.com/firasyahira05-ai/perpustakaan.git
cd perpustakaan
composer install


### Langkah 2: Siapkan Database

1. Buka *XAMPP Control Panel, lalu klik **Start* pada *Apache* dan *MySQL*.
2. Buka http://localhost/phpmyadmin.
3. Buat database baru bernama db_perpustakaan_laravel.

### Langkah 3: Konfigurasi .env

Salin file contoh, lalu buat kunci aplikasi:

bash
copy .env.example .env
php artisan key:generate


Atur koneksi database di file .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpustakaan_laravel
DB_USERNAME=root
DB_PASSWORD=


### Langkah 4: Migrasi Database

bash
php artisan migrate


### Langkah 5: Jalankan Server

bash
php artisan serve


Buka browser dan akses: http://127.0.0.1:8000

Setelah itu, buat akun lewat menu *Daftar*, lalu login.

---

## Struktur Direktori


app/
├── Http/Controllers/
│   ├── Controller.php
│   ├── AuthController.php   (login, daftar, logout)
│   └── BukuController.php   (data buku)
└── Models/
    ├── User.php
    └── Buku.php

database/
└── migrations/

resources/views/
├── auth/
│   ├── login.blade.php
│   └── daftar.blade.php
└── buku/

routes/
└── web.php


---

## Pengujian

Proyek ini memakai kerangka pengujian bawaan Laravel (PHPUnit). Untuk menjalankannya:

bash
php artisan test


---

## Teknologi

Laravel, PHP, MySQL, Blade, CSS.
