# Kasir RS Delta Surya - Web Application

Aplikasi web untuk manajemen kasir Rumah Sakit Delta Surya, dibangun dengan Laravel 12.

## Prasyarat (Prerequisites)

Anda dapat memilih menggunakan **Laragon** (Sangat disarankan untuk Windows) atau menginstal stack secara manual.

### Opsi A: Menggunakan Laragon (Windows)
1.  Buka Laragon.
2.  Pastikan **PHP 8.5** sudah terpilih (Menu > PHP > Version).
3.  Aktifkan **MySQL** dan **Redis**:
    - Menu > MySQL > Start MySQL.
    - Menu > Redis > Start Redis (Pastikan sudah terinstal di Laragon).
4.  Gunakan Terminal bawaan Laragon agar path PHP dan Composer otomatis terdeteksi.

### Opsi B: Instalasi Manual
- **PHP 8.5** (Disarankan versi terbaru yang stabil)
- **Composer** (Dependency Manager untuk PHP)
- **MySQL** (Database Server)
- **Redis** (Untuk Caching dan Queue)
- **Node.js & NPM** (Untuk kompilasi asset frontend/Vite)

---

## Langkah Instalasi

### 1. Clone Repository
```bash
git clone url-repo
cd kasir-rs-web
```

### 2. Instal Dependency PHP
```bash
composer install
```

### 3. Instal Dependency Frontend
```bash
npm install
```

### 4. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```

Buka file `.env` dan sesuaikan konfigurasi berikut:

#### Database (MySQL)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

#### Redis
```env
CACHE_STORE=redis
REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

#### Email (SMTP)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@deltasurya.com"
MAIL_FROM_NAME="RS Delta Surya"
```

#### Telegram Chatbot
```env
TELEGRAM_BOT_BASE_URL=https://api.telegram.org/bot
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_GROUP_ID=your_group_id
```

#### RS API
```env
RS_API_EMAIL=email_api
RS_API_PASSWORD=password_api
REPORT_RECEIVER_EMAIL=email_penerima
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Jalankan Migrasi & Seeder
Pastikan database sudah dibuat di MySQL (lewat HeidiSQL di Laragon atau phpMyAdmin) sebelum menjalankan perintah ini:
```bash
php artisan migrate --seed
```

### 7. Build Frontend Assets
```bash
# Untuk Development
npm run dev

# Untuk Production
npm run build
```

### 8. Jalankan Redis (Jika Manual)
Jika tidak menggunakan Laragon, jalankan Redis server di terminal terpisah:
```bash
redis-server
```

### 9. Jalankan Aplikasi
```bash
php artisan serve
```
Aplikasi dapat diakses melalui `http://localhost:8000`.

---

## Informasi Akun Default
Cek file `database/seeders/UserSeeder.php` untuk melihat daftar username dan password default yang bisa digunakan setelah menjalankan seeder.

## Fitur Utama
- Manajemen Billing/Invoice Pasien
- Integrasi Voucher Diskon Asuransi
- Export Laporan ke Excel
- Cetak PDF Invoice
- Log Aktivitas Lengkap 
- Notifikasi Telegram & Email
