
# Faculty Announcement Management System

Sistem web sederhana untuk mengelola pengumuman fakultas FH UGM menggunakan Laravel dan Bootstrap. Mendukung CRUD announcements, notifikasi email otomatis, like/comment dengan autentikasi manual, dan export PDF untuk transparansi dan efisiensi.

## Fitur Utama
- **CRUD Announcements**: Tambah, lihat, edit, hapus pengumuman dengan kategori (akademik/non-akademik).
- **Notifikasi Email Otomatis**: Kirim email ke subscriber saat pengumuman baru dibuat (agenik).
- **Like dan Comment**: Pengguna bisa like dan komentar pengumuman, tapi harus login terlebih dahulu (auth manual tanpa Breeze).
- **Filter dan Pencarian**: Filter berdasarkan kategori dan cari berdasarkan judul.
- **Export PDF**: Ekspor daftar pengumuman ke file PDF untuk laporan offline.

## Persyaratan Sistem
- PHP 8.1+
- Composer
- MySQL atau MariaDB
- Node.js (untuk build assets, opsional)
- Library tambahan: `barryvdh/laravel-dompdf` (untuk PDF)

## Instalasi dan Setup

### 1. Clone Repository
```bash
git clone https://github.com/your-username/faculty-announcements.git
cd faculty-announcements
```

### 2. Install Dependencies
```bash
composer install
npm install  # Opsional, jika ada assets custom
```

### 3. Setup Environment
- Copy file `.env.example` ke `.env`:
  ```bash
  cp .env.example .env
  ```
- Edit `.env` untuk konfigurasi database dan email:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=faculty_announcements
  DB_USERNAME=your_username
  DB_PASSWORD=your_password

  MAIL_MAILER=smtp
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=your-email@gmail.com
  MAIL_PASSWORD=your-app-password
  MAIL_ENCRYPTION=tls
  MAIL_FROM_ADDRESS=your-email@gmail.com
  MAIL_FROM_NAME="Faculty Announcements"
  ```
- Generate app key:
  ```bash
  php artisan key:generate
  ```

### 4. Setup Database
- Buat database baru di MySQL (nama: `faculty_announcements`).
- Jalankan migration:
  ```bash
  php artisan migrate
  ```

### 5. Jalankan Server
```bash
php artisan serve
```
- Akses website di `http://127.0.0.1:8000`.

## Penggunaan

### 1. Kelola Announcements
- **Tambah Pengumuman**: Klik "Add New Announcement", isi form, dan simpan. Email notifikasi otomatis dikirim.
- **Lihat Pengumuman**: Di halaman utama, lihat daftar dengan filter kategori atau pencarian judul.
- **Edit/Hapus**: Klik tombol di card pengumuman.

### 2. Like dan Comment
- Di halaman utama, klik "👍 Like" pada pengumuman.
- Tambah komentar di form bawah card.

### 3. Export PDF
- Klik "Export to PDF" di halaman utama untuk download file PDF dengan tabel pengumuman.

## Struktur File Utama
```
faculty-announcements/
├── app/
│   ├── Http/Controllers/
│   │   ├── AnnouncementController.php  # CRUD, like, comment, export PDF
│   └── Models/Announcement.php         # Model dengan relasi
├── database/migrations/                # Migration untuk announcements dan likes
├── resources/views/
│   ├── layouts/app.blade.php           # Layout utama dengan navbar
│   └── announcements/                  # Views CRUD, index, dll.
├── routes/web.php                      # Routing untuk semua fitur
└── .env                                # Konfigurasi database/email
```
# Faculty Announcement Management System

Sistem web sederhana untuk mengelola pengumuman fakultas FH UGM menggunakan Laravel dan Bootstrap. Mendukung CRUD announcements, notifikasi email otomatis, like/comment dengan autentikasi manual, dan export PDF untuk transparansi dan efisiensi.

## Fitur Utama
- **CRUD Announcements**: Tambah, lihat, edit, hapus pengumuman dengan kategori (akademik/non-akademik).
- **Notifikasi Email Otomatis**: Kirim email ke subscriber saat pengumuman baru dibuat (agenik).
- **Like dan Comment**: Pengguna bisa like dan komentar pengumuman.
- **Filter dan Pencarian**: Filter berdasarkan kategori dan cari berdasarkan judul.
- **Export PDF**: Ekspor daftar pengumuman ke file PDF untuk laporan offline.

## Persyaratan Sistem
- PHP 8.1+
- Composer
- MySQL atau MariaDB
- Node.js (untuk build assets, opsional)
- Library tambahan: `barryvdh/laravel-dompdf` (untuk PDF)

## Instalasi dan Setup

### 1. Clone Repository
```bash
git clone https://github.com/your-username/faculty-announcements.git
cd faculty-announcements
```

### 2. Install Dependencies
```bash
composer install
npm install  # Opsional, jika ada assets custom
```

### 3. Setup Environment
- Copy file `.env.example` ke `.env`:
  ```bash
  cp .env.example .env
  ```
- Edit `.env` untuk konfigurasi database dan email:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=faculty_announcements
  DB_USERNAME=your_username
  DB_PASSWORD=your_password

  MAIL_MAILER=smtp
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=your-email@gmail.com
  MAIL_PASSWORD=your-app-password
  MAIL_ENCRYPTION=tls
  MAIL_FROM_ADDRESS=your-email@gmail.com
  MAIL_FROM_NAME="Faculty Announcements"
  ```
- Generate app key:
  ```bash
  php artisan key:generate
  ```

### 4. Setup Database
- Buat database baru di MySQL (nama: `faculty_announcements`).
- Jalankan migration:
  ```bash
  php artisan migrate
  ```

### 5. Jalankan Server
```bash
php artisan serve
```
- Akses website di `http://127.0.0.1:8000`.

## Penggunaan

### 1. Kelola Announcements
- **Tambah Pengumuman**: Klik "Add New Announcement", isi form, dan simpan. Email notifikasi otomatis dikirim.
- **Lihat Pengumuman**: Di halaman utama, lihat daftar dengan filter kategori atau pencarian judul.
- **Edit/Hapus**: Klik tombol di card pengumuman.

### 2. Like dan Comment
- Di halaman utama, klik "👍 Like" pada pengumuman.
- Tambah komentar di form bawah card.

### 3. Export PDF
- Klik "Export to PDF" di halaman utama untuk download file PDF dengan tabel pengumuman.

## Struktur File Utama
```
faculty-announcements/
├── app/
│   ├── Http/Controllers/
│   │   ├── AnnouncementController.php  # CRUD, like, comment, export PDF
│   └── Models/Announcement.php         # Model dengan relasi
├── database/migrations/                # Migration untuk announcements dan likes
├── resources/views/
│   ├── layouts/app.blade.php           # Layout utama dengan navbar
│   └── announcements/                  # Views CRUD, index, dll.
├── routes/web.php                      # Routing untuk semua fitur
└── .env                                # Konfigurasi database/email
```