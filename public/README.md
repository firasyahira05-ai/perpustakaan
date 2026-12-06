# Sistem Data Buku Perpustakaan (Laravel + MySQL)

Fitur: registrasi (otomatis login), login, logout (session), tambah, tampil, edit, hapus,
dan pencarian data buku berdasarkan judul atau pengarang.

## Cara menjalankan
1. Pasang PHP 8.2+ (XAMPP terbaru) dan Composer. Nyalakan Apache dan MySQL di XAMPP.
2. Buat proyek Laravel baru:
   ```
   composer create-project laravel/laravel perpustakaan-laravel
   cd perpustakaan-laravel
   ```
3. Salin SEMUA isi folder ini (app, database, public, resources, routes) ke dalam folder
   `perpustakaan-laravel`, pilih Replace kalau ditanya (file `routes/web.php` akan ditimpa).
4. Buat database `db_perpustakaan` di phpMyAdmin, lalu ubah file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_perpustakaan
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan:
   ```
   php artisan migrate --seed
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000, klik "Daftar akun baru", lalu masuk.
