# Panduan Instalasi Cepat

Proyek ini berisi source aplikasi yang dipasang di atas skeleton Laravel 11 resmi. Hal ini menjaga struktur konfigurasi framework tetap standar.

## Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB

## Langkah instalasi

```bash
composer create-project laravel/laravel task-manager
```

Setelah proses selesai, salin folder berikut dari proyek ini ke folder `task-manager` dan pilih **replace/overwrite** apabila diminta:

```text
app
database
resources
routes
public
```

Kemudian, dari folder `task-manager`:

```bash
copy .env.example .env
php artisan key:generate
```

Buat database bernama `task_manager`, lalu sesuaikan konfigurasi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`. Setelah itu:

```bash
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000` dan buat akun untuk mulai menggunakan aplikasi.

## Persiapan screenshot portofolio

1. Buat akun baru.
2. Tambahkan minimal tiga tugas dengan status dan prioritas yang berbeda.
3. Ambil screenshot halaman login, dashboard, dan halaman tambah tugas.
4. Masukkan screenshot dan tautan GitHub ke PDF tugas nomor 2 untuk LokalKotim.ID.
