# 🤖 DN ROBOCO 27

**DN ROBOCO 27** adalah website pengelolaan kompetisi robotika yang dikembangkan menggunakan framework Laravel. Website ini dirancang untuk membantu proses administrasi perlombaan, mulai dari pengelolaan pendaftaran peserta hingga pengelolaan informasi kompetisi.

Repository ini digunakan sebagai pusat pengembangan sistem informasi perlombaan robotika DN Roboco 27.

## ✨ Features

### Admin Dashboard
- Dashboard statistik pengelolaan perlombaan.
- Visualisasi data menggunakan Chart.js.
- Sidebar navigasi responsif.
- Dark mode dan light mode.
- Tampilan responsif untuk desktop dan mobile.

### Registration Management
- Pengelolaan data pendaftaran tim.
- Pengelolaan nama tim dan kategori lomba.
- Pengelolaan data anggota tim.
- Upload identitas anggota.
- Upload foto anggota.
- Upload bukti pembayaran.
- Menampilkan dan mengelola data pendaftar.
- Pencarian data berdasarkan nama tim.

### Competition Management
- Pengelolaan kategori perlombaan.
- Informasi kategori Robot Sumo.
- Informasi kategori Robot Soccer.

### Sponsor Management
- Pengelolaan data sponsor.
- Pengelolaan informasi sponsor.

### Authentication
- Login administrator.
- Autentikasi menggunakan Laravel.
- Logout administrator.
- Proteksi halaman admin.

## 🛠️ Tech Stack

| Technology | Description |
|---|---|
| Laravel | Backend Framework |
| PHP | Programming Language |
| MySQL | Database Management System |
| Blade | Template Engine |
| Tailwind CSS | CSS Framework |
| JavaScript | Client-side Scripting |
| Chart.js | Data Visualization |
| Lucide Icons | Icon Library |
| Vite | Frontend Build Tool |
| Git & GitHub | Version Control |

## 📋 Requirements

Pastikan perangkat sudah memiliki:

- PHP
- Composer
- MySQL
- Node.js
- npm
- Git
- XAMPP (opsional, untuk lingkungan lokal Windows)

## 🚀 Installation

### 1. Clone Repository

```bash
git clone https://github.com/zoozcode/dn-roboco-27.git
```

Masuk ke direktori project:

```bash
cd dn-roboco-27
```

### 2. Install Dependencies

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Setup Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Untuk pengguna Windows CMD:

```cmd
copy .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Configuration

Buat database baru melalui MySQL atau phpMyAdmin.

Contoh nama database:

`dnroboco27`

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dnroboco27
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan konfigurasi dengan database lokal masing-masing.

### 6. Run Migration

Jalankan migration untuk membuat tabel database:

```bash
php artisan migrate
```

### 7. Run Seeder

Jika tersedia data awal pada seeder, jalankan:

```bash
php artisan db:seed
```

Atau jalankan migration sekaligus seeder:

```bash
php artisan migrate --seed
```

### 8. Setup Storage

Buat symbolic link agar file yang diunggah dapat diakses melalui browser:

```bash
php artisan storage:link
```

### 9. Run Development Server

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian buka terminal baru dan jalankan Vite:

```bash
npm run dev
```

Buka website melalui browser:

```text
http://127.0.0.1:8000
```

## ⚡ Quick Start

Jika seluruh konfigurasi sudah selesai, jalankan dua terminal berikut.

**Terminal 1 — Laravel**

```bash
php artisan serve
```

**Terminal 2 — Vite**

```bash
npm run dev
```

## 🗄️ Database Commands

| Command | Description |
|---|---|
| `php artisan migrate` | Menjalankan migration |
| `php artisan db:seed` | Menjalankan seeder |
| `php artisan migrate --seed` | Migration dan seeder |
| `php artisan migrate:fresh` | Menghapus seluruh tabel dan migrate ulang |
| `php artisan migrate:fresh --seed` | Reset database dan menjalankan seeder |
| `php artisan migrate:rollback` | Membatalkan migration terakhir |

> **Warning:** Perintah `migrate:fresh` akan menghapus seluruh tabel beserta datanya. Gunakan dengan hati-hati.

## 🧹 Cache Management

Untuk membersihkan cache Laravel ketika mengalami error konfigurasi atau perubahan kode:

```bash
php artisan optimize:clear
```

Untuk mengoptimalkan cache aplikasi:

```bash
php artisan optimize
```

Untuk memperbarui autoload Composer:

```bash
composer dump-autoload
```

## 📁 Project Structure

```text
dn-roboco-27/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── bootstrap/
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── image/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── Admin/
│       └── Authentikasi/
│
├── routes/
│   └── web.php
│
├── storage/
│   └── app/
│
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

*Struktur di atas merupakan gambaran direktori utama project.*

## 🔄 Updating Project

Untuk mengambil perubahan terbaru dari repository:

```bash
git pull origin main
```

Jika terdapat perubahan dependency:

```bash
composer install
npm install
```

Jika terdapat migration baru:

```bash
php artisan migrate
```

Jika terdapat perubahan autoload:

```bash
composer dump-autoload
```

Jika mengalami masalah cache:

```bash
php artisan optimize:clear
```

## 🔐 Security

Beberapa hal yang perlu diperhatikan:

- Jangan mengunggah file `.env` ke GitHub.
- Jangan membagikan password database maupun API keys.
- Gunakan `.env.example` sebagai template konfigurasi.
- Pastikan file sensitif terdaftar di `.gitignore`.
- Gunakan autentikasi untuk melindungi halaman administrator.
- Pastikan validasi diterapkan pada setiap file yang diunggah.

## 📦 Repository

**GitHub Repository:**

https://github.com/zoozcode/dn-roboco-27

## 👨‍💻 Development

Developed for:

**DN ROBOCO 27 — Robotic Competition**

A Laravel-based web application for robotics competition management. 🤖

---

**DN ROBOCO 27 © 2026**
