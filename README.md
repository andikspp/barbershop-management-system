# CukurKu - Barbershop Management System

Aplikasi manajemen operasional barbershop berbasis Laravel untuk membantu proses harian seperti pengelolaan layanan, data kapster, customer, booking, antrian, dashboard performa, dan pembaruan status pembayaran.

## Fitur Utama

- Dashboard ringkasan operasional harian dan bulanan.
- Manajemen layanan: tambah, ubah, hapus, aktif/nonaktif layanan.
- Manajemen kapster: data kapster, status aktif, dan jadwal kerja per hari.
- Manajemen customer: CRUD customer + riwayat kunjungan per customer.
- Booking layanan dengan banyak item layanan dalam 1 transaksi.
- Cek ketersediaan kapster otomatis berdasarkan jadwal dan bentrok jam booking.
- Antrian harian berdasarkan booking dengan status `pending` dan `in_progress`.
- Update pembayaran booking (`unpaid`/`paid`) dengan metode `cash`, `qris`, `debit`.
- Auth bawaan Laravel Breeze (login, register, reset password, profile).

## Tech Stack

- Backend: Laravel 12, PHP 8.2+
- Frontend: Blade, Tailwind CSS, Alpine.js, Vite
- Database: MySQL / PostgreSQL (disarankan MySQL untuk setup Laragon)
- Testing: PHPUnit (Laravel test runner)

## Struktur Modul

- `Dashboard` - statistik booking, pendapatan, layanan populer, aktivitas terbaru.
- `Services` - katalog layanan beserta harga dan durasi.
- `Kapster` - data staff dan jadwal kerja mingguan.
- `Customer` - data pelanggan dan histori kunjungan.
- `Booking` - transaksi booking, detail item layanan, status booking, dan pembayaran.
- `Antrian` - daftar antrian aktif hari ini.

## Alur Booking Singkat

1. Admin membuat data layanan, kapster, dan customer.
2. Saat membuat booking, sistem menghitung item layanan (qty, durasi, subtotal).
3. Endpoint `booking/available-staff` membantu memilih kapster yang tidak bentrok jadwal.
4. Booking dibuat dengan kode otomatis format `BK-YYYYMMDD-XXXX`.
5. Saat pembayaran, status diubah ke `paid` atau `unpaid`.
6. Untuk metode `cash`, nominal uang masuk harus >= total bayar dan kembalian dihitung otomatis.

## Prasyarat

- PHP `>= 8.2`
- Composer `>= 2.x`
- Node.js `>= 18`
- NPM
- Database server aktif (MySQL/PostgreSQL)

## Instalasi Lokal

1. Clone repository.
2. Install dependency backend dan frontend:

```bash
composer install
npm install
```

3. Copy env dan generate app key:

```bash
cp .env.example .env
php artisan key:generate
```

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

4. Atur koneksi database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barbershop_system
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

6. Build asset frontend:

```bash
npm run build
```

## Menjalankan Aplikasi (Development)

Opsi 1 (recommended, semua proses berjalan bersamaan):

```bash
composer run dev
```

Script ini menjalankan:
- `php artisan serve`
- `php artisan queue:listen`
- `npm run dev`

Opsi 2 (manual):

```bash
php artisan serve
npm run dev
```

Akses aplikasi di `http://127.0.0.1:8000`.

## Akun Awal Seeder

Jika menjalankan `php artisan migrate --seed`, user default:

- Email: `test@example.com`
- Password: `12341234`

## Perintah Penting

```bash
# Jalankan test
php artisan test

# Clear cache config
php artisan config:clear

# Build asset production
npm run build
```

## Catatan Implementasi

- Data domain utama (`services`, `staffs`, `customers`, `bookings`) menggunakan `barbershop_id`.
- Saat ini, controller menggunakan fallback `barbershop_id = 1` jika user tidak memiliki properti `barbershop_id`.
- Endpoint aplikasi saat ini berfokus pada web app internal (Blade), belum API publik.

## Struktur Direktori Penting

- `app/Http/Controllers` - controller fitur utama.
- `app/Services` - business logic per modul.
- `app/Models` - model Eloquent.
- `database/migrations` - skema database.
- `resources/views` - tampilan Blade.
- `routes/web.php` - routing web.

## Kontribusi

1. Buat branch fitur baru dari branch utama.
2. Lakukan perubahan dan test lokal.
3. Buka pull request dengan deskripsi perubahan yang jelas.

## Lisensi

Project ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
