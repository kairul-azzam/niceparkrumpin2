# The Nice Park Rumpin — Web Ticketing App

Aplikasi web ticketing untuk **The Nice Park Rumpin** yang dibangun dengan Laravel 13. Memungkinkan pengunjung membeli tiket umum dan mengajukan paket kunjungan sekolah secara online.

---

## 🚀 Instalasi

### Prasyarat
- PHP 8.3+
- Composer
- MySQL 8.0+
- Node.js & npm
- Akun [Midtrans Sandbox](https://dashboard.sandbox.midtrans.com)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <url-repository>
cd nice-park-rumpin

# 2. Install dependencies PHP
composer install

# 3. Install dependencies JavaScript
npm install

# 4. Salin file konfigurasi
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Buat database MySQL
# (Buka MySQL dan jalankan:)
# CREATE DATABASE nice_park_rumpin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 7. Jalankan migrasi dan seeder
php artisan migrate --seed

# 8. Buat symbolic link untuk storage
php artisan storage:link

# 9. Build assets frontend
npm run build
```

---

## ⚙️ Konfigurasi .env

Buka file `.env` dan isi bagian berikut:

```env
# Database
DB_DATABASE=nice_park_rumpin
DB_USERNAME=root
DB_PASSWORD=        # isi sesuai password MySQL kamu

# Midtrans Sandbox
# Dapatkan dari: https://dashboard.sandbox.midtrans.com → Settings → Access Keys
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

> ⚠️ **JANGAN** commit file `.env` ke repository. File `.env.example` sudah disediakan sebagai template tanpa kunci rahasia.

---

## 👤 Akun Uji (Setelah Seeder)

| Role     | Email                | Password  |
|----------|----------------------|-----------|
| Admin    | admin@niceparkrumpin.com | password |
| Customer | budi@example.com     | password  |
| Customer | siti@example.com     | password  |

---

## 🏃 Menjalankan Aplikasi

```bash
# Mode development (PHP server + Vite secara bersamaan)
php artisan serve

# Di terminal lain
npm run dev
```

Buka browser: [http://localhost:8000](http://localhost:8000)

---

## 🧪 Menjalankan Test

```bash
# Jalankan semua test
php artisan test

# Jalankan test spesifik
php artisan test --filter=AuthTest
php artisan test --filter=PaymentTest

# Jalankan dengan output detail
php artisan test --verbose
```

---

## 🔗 Menguji Webhook Midtrans Secara Lokal (dengan ngrok)

Karena Midtrans perlu mengirim notifikasi ke server kamu, URL harus bisa diakses dari internet. Gunakan **ngrok**:

### Langkah-langkah:

1. **Install ngrok**: [https://ngrok.com/download](https://ngrok.com/download)

2. **Jalankan aplikasi Laravel**:
   ```bash
   php artisan serve
   ```

3. **Buka tunnel ngrok** (di terminal lain):
   ```bash
   ngrok http 8000
   ```

4. **Salin URL ngrok**, contoh: `https://abc123.ngrok-free.app`

5. **Daftarkan URL webhook di Midtrans Sandbox**:
   - Login ke [dashboard.sandbox.midtrans.com](https://dashboard.sandbox.midtrans.com)
   - Buka: Settings → Configuration
   - Isi **Payment Notification URL**:
     ```
     https://abc123.ngrok-free.app/payment/notification
     ```
   - Klik Save

6. **Lakukan transaksi uji** dan pantau log di terminal Laravel.

> 💡 URL ngrok berubah setiap kali dijalankan ulang (kecuali pakai akun berbayar). Perbarui URL webhook setiap sesi development.

---

## 📊 Kartu Uji Midtrans Sandbox

| Kartu          | Nomor               | CVV | Kadaluarsa |
|----------------|---------------------|-----|------------|
| Visa (sukses)  | 4811 1111 1111 1114 | 123 | 01/39      |
| Visa (gagal)   | 4911 1111 1111 1113 | 123 | 01/39      |

Referensi lengkap: [docs.midtrans.com/docs/testing-payment](https://docs.midtrans.com/docs/testing-payment)

---

## 📁 Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/        ← Controller untuk halaman admin
│   │   ├── Auth/         ← Login, register, logout
│   │   └── Customer/     ← Controller untuk pelanggan
│   ├── Middleware/        ← Middleware role (admin/customer)
│   └── Requests/         ← Validasi input (FormRequest)
├── Models/               ← Model Eloquent + relasi
├── Policies/             ← Otorisasi kepemilikan data
└── Services/             ← Logika bisnis (pembayaran, e-ticket)
database/
├── migrations/           ← Skema tabel database
├── factories/            ← Factory untuk data uji
└── seeders/              ← Data awal (admin, tiket, paket)
public/images/
├── tickets/              ← Gambar tiket yang diupload
└── packages/             ← Gambar paket sekolah yang diupload
resources/views/
├── layouts/              ← Template Blade (guest, customer, admin)
├── auth/                 ← Halaman login & register
├── admin/                ← Halaman-halaman admin
└── customer/             ← Halaman-halaman pelanggan
```

---

## 🛠️ Tech Stack

- **Backend**: Laravel 13, PHP 8.4
- **Database**: MySQL 8.0
- **Frontend**: Blade + Tailwind CSS v4 + Vite
- **Payment**: Midtrans Sandbox (Snap)
- **Testing**: Pest (PHP Unit Testing)

---

## 📝 Catatan untuk Laporan Pengujian

Lihat dokumen terpisah: `docs/laporan-pengujian.md` (dibuat di Tahap 10)

---

*Dibuat untuk Ujian Sertifikasi SMK — The Nice Park Rumpin Ticketing System*
