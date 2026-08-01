# Sistem Persetujuan Dokumen

## Deskripsi

Sistem Persetujuan Dokumen merupakan aplikasi berbasis web yang digunakan untuk mengelola proses permohonan dokumen oleh pemohon hingga proses persetujuan oleh penilai.

Aplikasi ini dibuat menggunakan Laravel 12, Vue 3, Inertia.js dan PostgreSQL/MySQL sebagai bagian dari Technical Test Full Stack Programmer.

---

## Fitur

### Admin
- Login
- Kelola User
- Kelola Project

### Pemohon
- Membuat permohonan dokumen
- Upload dokumen
- Edit draft
- Submit permohonan
- Melihat status permohonan
- Melihat riwayat penilaian
- Melihat riwayat revisi

### Penilai
- Melihat daftar permohonan
- Melakukan Approval
- Memberikan Revisi
- Menolak permohonan
- Melihat histori seluruh penilaian

---

## Teknologi

- PHP 8.2
- Laravel 12
- Vue 3
- Inertia.js
- Tailwind CSS
- MySQL / PostgreSQL
- Spatie Laravel Permission
- SweetAlert2

---

## Cara Instalasi

Clone repository

```bash
git clone https://gitlab.com/username/nama-project.git
```

Masuk ke folder project

```bash
cd nama-project
```

Install dependency Laravel

```bash
composer install
```

Install dependency Vue

```bash
npm install
```

Copy file environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Konfigurasi database pada file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_persetujuan_dokumen
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration

```bash
php artisan migrate
```

Jika tersedia seeder

```bash
php artisan db:seed
```

Jalankan aplikasi

```bash
php artisan serve
```

Jalankan Vite

```bash
npm run dev
```

---

## Akun Login

### Admin

Email

```
admin@dokumen.com
```

Password

```
Password123!
```

---

### Penilai

Email

```
penilai@dokumen.com
```

Password

```
Password123!
```

---

### Pemohon

Email

```
pemohon@dokumen.com
```

Password

```
Password123!
```

---

## Struktur Project

```
app/
resources/js/
routes/
database/
storage/
```

---

## Optimasi yang Diterapkan

- Database Index
- Eager Loading (with())
- Pagination
- Search
- Validasi Form Request
- Clean Code
- Role & Permission menggunakan Spatie

---

## Author

Nama : Akbar

Technical Test Full Stack Programmer