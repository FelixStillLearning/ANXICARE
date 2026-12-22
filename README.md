# ANXICARE

Aplikasi web layanan konsultasi kesehatan mental / kecemasan (proyek mata kuliah Pemrograman Web) yang dibangun dengan **Laravel 10**.

---

## Fitur Utama

Berdasarkan routing (`routes/web.php`), controller (`app/Http/Controllers/`), dan view (`resources/views/`):

- **Autentikasi & Profil**: Registrasi, login, reset password, dan pengelolaan profil (Laravel Breeze).
- **Portal Pasien** (`resources/views/pasien/`):
  - Dashboard pasien & halaman tentang.
  - **Jurnal harian**: melihat, menambah, dan mengedit jurnal (`JurnalController`).
  - **Konsultasi & Jadwal**: memilih jadwal konsultasi, mengikuti sesi konsultasi/chat (`KonsultasiController`, `JadwalKonsulController`, `ChatController`).
  - **Pembayaran**: proses pembayaran dan verifikasi pembayaran (`payment.blade.php`, `verif_bayar.blade.php`).
- **Portal Psikolog** (`resources/views/psikolog/`):
  - Dashboard psikolog & daftar pasien.
  - **Catatan konsultasi**: melihat dan membuat catatan konsultasi pasien.
  - Manajemen profil psikolog.
- **Portal Admin**:
  - Manajemen pasien, psikolog, jadwal psikolog, pengguna, konsultasi, rating, dan pembayaran (`Admin*Controller`).

---

## Teknologi

- **Backend**: PHP 8.1+, Laravel 10, Laravel Breeze, Laravel Sanctum
- **Frontend**: Blade Templates, Tailwind CSS 3, Alpine.js 3, Vite 5, Axios
- **Database**: MySQL (default di `.env.example`: `kondeseling_db`)

---

## Cara Menjalankan

### Prasyarat
- PHP 8.1+ & Composer
- Node.js & npm
- MySQL

### Langkah Instalasi
```bash
# 1. Instal dependensi PHP dan frontend
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di `.env`, lalu jalankan:

```bash
# 3. Migrasi & seeder database
php artisan migrate --seed

# 4. Jalankan server pengembangan (2 terminal)
php artisan serve
npm run dev
```

Akses aplikasi di `http://127.0.0.1:8000`.
