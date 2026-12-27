# Orbit Nails — CodeIgniter 4 + Bootstrap 5

Aplikasi booking nail art (studio & home service) sesuai desain Orbit Nails.
CodeIgniter 4.7.7, Bootstrap 5, font Poppins. Semua aset disimpan lokal (bisa jalan tanpa internet).
**Tidak perlu `composer install`**: folder `system/` sudah disertakan.

## Kebutuhan
PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`) dan MySQL/MariaDB. Di XAMPP, aktifkan
`extension=intl` pada `php.ini` bila belum aktif.

## Cara menjalankan
1. Ekstrak folder `orbit-nails`.
2. Buat database `orbit_nails`, lalu pilih salah satu:
   - impor `database.sql` lewat phpMyAdmin, **atau**
   - `php spark migrate` lalu `php spark db:seed OrbitSeeder`
3. Sesuaikan user/password database di file `.env` (tersembunyi di sebagian file manager).
4. `php spark serve`, buka http://localhost:8080

Tanpa MySQL: di `.env`, komentari blok MySQL, aktifkan dua baris SQLite (perlu ekstensi `sqlite3`),
lalu jalankan migrate dan seed.

## Akun contoh (ganti sebelum dipakai sungguhan)
| Peran | Email | Kata sandi |
|---|---|---|
| Pelanggan | nadia@email.com | nadia123 |
| Admin | admin@orbitnails.id | admin123 |

Pelanggan contoh lain (alya@, sinta@, rani@, dewi@email.com) memakai sandi `demo1234`.

## Tanggal demo
`.env` berisi `orbit.demoDate` sehingga "hari ini" = 19 Juni 2026, sama dengan desain.
**Hapus baris itu untuk memakai tanggal asli.** Data contoh Juni memuat beberapa pesanan selesai
bertanggal setelah 19 Juni agar grafik mingguan menyerupai desain.

## Aturan yang saya tetapkan (desain tidak menyebutkannya)
- Satu nail artist: jadwal tidak boleh tumpang tindih, dan layanan harus selesai sebelum jam tutup.
- Booking paling jauh 60 hari ke depan.
- Pendapatan dan peringkat desain dihitung dari pesanan berstatus Selesai.
- Pembayaran di tempat (tidak ada payment gateway). Peta pada home service hanya ilustrasi.

## Struktur
- `app/Controllers` — `Auth`, `Customer`, `Booking`, `Admin/*`
- `app/Models`, `app/Libraries/Schedule.php` (aturan jam)
- `app/Database` — migrasi dan data contoh
- `app/Views` — `auth`, `customer`, `admin`, `layouts`, `partials`
- `public/assets`, `public/uploads/designs`

Untuk hosting: arahkan document root ke folder `public/`, ubah `app.baseURL`, biarkan
`CI_ENVIRONMENT = production` (ubah ke `development` saat mencari bug).
