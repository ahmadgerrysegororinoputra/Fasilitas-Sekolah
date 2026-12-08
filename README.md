# Project Laravel — Fasilitas Sekolah

Project ini adalah aplikasi pengaduan fasilitas sekolah.

Fitur utama:
- Register, Login, Logout
- Role: siswa, guru, teknisi, admin
- Siswa/user dapat membuat komplain fasilitas
- Komplain dapat ditujukan ke guru atau teknisi
- Upload foto kerusakan
- Foto disimpan melalui Laravel Storage
- Data komplain tersimpan di MySQL
- Guru/teknisi dapat melihat komplain yang ditugaskan
- Admin dapat melihat semua komplain dan mengubah status
- CRUD data komplain milik user
- Middleware untuk membatasi akses berdasarkan role

## 1. Instalasi

Buat project Laravel baru jika belum punya:

```bash
composer create-project laravel/laravel fasilitas-sekolah
cd fasilitas-sekolah
```

Salin file dari folder project ini ke project Laravel kamu dengan mempertahankan struktur folder.

## 2. Database

Buat database MySQL, misalnya:

```sql
CREATE DATABASE fasilitas_sekolah;
```

Atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fasilitas_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Migration

Jalankan:

```bash
php artisan migrate
```

Lalu buat symbolic link storage:

```bash
php artisan storage:link
```

## 4. Seeder akun contoh

Jalankan:

```bash
php artisan db:seed
```

Akun contoh:

- Admin: admin@sekolah.test / password
- Guru: guru@sekolah.test / password
- Teknisi: teknisi@sekolah.test / password
- Siswa: siswa@sekolah.test / password

## 5. Jalankan

```bash
php artisan serve
```

Buka:

http://127.0.0.1:8000

## Alur aplikasi

Siswa login -> Dashboard -> Buat Komplain -> isi fasilitas, lokasi, tujuan guru/teknisi, deskripsi, dan foto -> Simpan.

Guru/Teknisi login -> Dashboard -> melihat komplain yang ditugaskan -> mengubah status.

Admin login -> Dashboard -> melihat seluruh komplain -> mengatur penerima dan status.

## Catatan

Folder `vendor` tidak disertakan. Setelah membuat project Laravel baru, jalankan `composer install` bila diperlukan.
