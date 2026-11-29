# 🤖 DN ROBOCO 27

Website pengelolaan lomba robotika DN Roboco 27 yang dibangun menggunakan framework Laravel. Repository ini digunakan untuk pengembangan sistem web perlombaan robotika.

## 🛠️ Tech Stack

- **Laravel** — Backend Framework
- **PHP** — Programming Language
- **MySQL** — Database
- **Blade** — Template Engine
- **JavaScript** — Client-side scripting
- **Vite** — Frontend build tool
- **Bootstrap / CSS** — Styling

## 📋 Requirements

Pastikan perangkat sudah terinstall:

- PHP
- Composer
- MySQL
- Node.js & npm
- Git

## 🚀 Installation

### 1. Clone Repository

```bash
git clone https://github.com/zoozcode/dn-roboco-27.git
```

Masuk ke folder project:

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

Copy file `.env.example` menjadi `.env`:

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

Buat database baru melalui MySQL atau phpMyAdmin, lalu konfigurasi file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dn_roboco_27
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan konfigurasi database dengan lingkungan lokal.

### 6. Run Migration

Jalankan migration untuk membuat tabel database:

```bash
php artisan migrate
```

### 7. Run Seeder

Jika project memiliki seeder untuk data awal, jalankan:

```bash
php artisan db:seed
```

Atau jalankan migration sekaligus seeder:

```bash
php artisan migrate --seed
```

### 8. Run Development Server

Jalankan Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal lain:

```bash
npm run dev
```

Buka website melalui browser:

```text
http://127.0.0.1:8000
```

## ⚡ Quick Start

Jika project sudah selesai dikonfigurasi, jalankan:

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

## 🗄️ Database Commands

| Command | Description |
|---|---|
| `php artisan migrate` | Menjalankan migration |
| `php artisan db:seed` | Menambahkan data seeder |
| `php artisan migrate --seed` | Migration + seeder |
| `php artisan migrate:fresh` | Reset semua tabel dan migrate ulang |
| `php artisan migrate:fresh --seed` | Reset tabel, migrate, dan seeder |
| `php artisan migrate:rollback` | Membatalkan migration terakhir |

> **Warning:** `migrate:fresh` akan menghapus semua tabel beserta datanya.

## 🧹 Clear Cache

Jika mengalami error konfigurasi atau cache:

```bash
php artisan optimize:clear
```

## 📁 Project Structure

```text
dn-roboco-27/
├── app/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## 🔄 Updating Project

Untuk mengambil update terbaru dari repository:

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

## 🔐 Security

- Jangan upload file `.env` ke GitHub.
- Jangan membagikan password database atau API keys.
- Gunakan `.env.example` sebagai template konfigurasi.
- Pastikan file sensitif masuk ke `.gitignore`.

## 📦 Repository

GitHub: [zoozcode/dn-roboco-27](https://github.com/zoozcode/dn-roboco-27)

---

Developed for **DN Roboco 27 — Robotic Competition** 🤖
