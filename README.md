# Free Tailwind Dashboard

Dashboard berbasis **Laravel 13**, **Fortify**, **Livewire 4**, dan **Tailwind CSS 4** untuk mengelola Categories, Posts, dan Users. Dilengkapi sidebar responsif, mode gelap, serta pengolahan foto menggunakan **Intervention Image**.

## Teknologi

- Laravel 13 dan Laravel Fortify
- Livewire 4 dan Alpine.js
- Tailwind CSS 4 dan Vite 8
- Intervention Image 4 dengan driver GD
- ApexCharts
- MySQL atau SQLite
- PHPUnit

## Fitur

- Login, registrasi, logout, verifikasi email, dan reset password.
- Role admin dan operator. Akun registrasi dibuat sebagai operator dan wajib memverifikasi email sebelum membuka dashboard.
- Dashboard dengan ringkasan jumlah kategori, post, dan pengguna, serta grafik post bulanan pada tahun berjalan.
- CRUD Categories dengan pencarian, pagination, modal tambah/edit, dan halaman tambah terpisah.
- CRUD Posts dengan pencarian, filter kategori, pagination, modal tambah/edit, dan halaman tambah terpisah.
- Select kategori dengan pencarian pada filter, modal, dan halaman tambah Post.
- Pengelolaan Users khusus admin, termasuk role, foto, dan soft delete.
- Profile untuk memperbarui nama, foto, dan password. Perubahan email dilakukan admin melalui menu Users.
- Preview foto sementara tanpa indikator proses. Foto diproses setelah tombol simpan diklik menggunakan Intervention Image menjadi JPG 320 × 320 dengan kualitas 85.
- Validasi foto JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.
- Popup sukses bergaya SweetAlert dan dialog konfirmasi hapus menggunakan komponen Blade dan Alpine.js.
- Tampilan responsif dengan sidebar yang dapat diciutkan dan dukungan mode gelap.

## Kebutuhan

- PHP 8.3 atau lebih baru beserta ekstensi yang dibutuhkan Laravel dan GD untuk pengolahan foto.
- Composer.
- Node.js 20.19+ atau 22.12+ yang memenuhi persyaratan Vite 8, serta npm.
- SQLite atau MySQL.

## Instalasi

Clone repository dan masuk ke folder project:

```bash
git clone https://github.com/suendri/free-tailwind-dashboard.git
cd free-tailwind-dashboard
```

Install dependency:

```bash
composer install
npm ci
```

Salin file environment dan generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan `APP_NAME`, `APP_URL`, koneksi database, dan konfigurasi email pada `.env`.

Konfigurasi bawaan memakai SQLite. Buat file database sebelum migrasi jika belum tersedia:

```bash
touch database/database.sqlite
```

Jika memakai MySQL, buat database terlebih dahulu dan sesuaikan pengaturan `DB_*` pada `.env`.

Jalankan migrasi:

```bash
php artisan migrate
```

## Menjalankan Aplikasi

Jalankan server aplikasi, Vite, queue worker, dan log viewer sekaligus:

```bash
composer run dev
```

Buka alamat aplikasi yang ditampilkan oleh server pada terminal.

Untuk membuat aset frontend produksi:

```bash
npm run build
```

## Akun dan Email

Daftarkan akun melalui halaman Registrasi. Akun baru mendapat role operator. Untuk akses pengelolaan Users, siapkan akun admin melalui pengelolaan database atau proses provisioning yang sesuai lingkungan Anda.

Pengaturan bawaan `MAIL_MAILER=log` menulis email verifikasi dan reset password ke `storage/logs/laravel.log`. Gunakan konfigurasi SMTP atau layanan email untuk mengirim email sungguhan.

Foto pengguna disimpan di `storage/app/private/user` dan ditampilkan melalui route yang memerlukan login serta membatasi akses ke pemilik foto atau admin. Foto lama dihapus setelah foto pengganti berhasil disimpan.

Untuk instalasi lama, pindahkan foto secara manual dari `public/uploads/user` ke `storage/app/private/user` dengan mempertahankan nama file.

## Pengujian

Jalankan seluruh test suite:

```bash
php artisan test --compact
```

Atau jalankan tes untuk fitur tertentu:

```bash
php artisan test --compact tests/Feature/Livewire/CategoryIndexTest.php
php artisan test --compact tests/Feature/PostCrudTest.php
php artisan test --compact tests/Feature/UserManagementTest.php
php artisan test --compact tests/Feature/ProfileTest.php
```
