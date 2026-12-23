# Inventra

Inventra adalah aplikasi web untuk membantu pengelolaan inventaris dan peminjaman Laboratorium Komputer PTIK UNS. Aplikasi menyediakan portal admin laboratorium dan portal mahasiswa dengan akses yang dibatasi berdasarkan role.

## Fitur

### Portal admin

- Dashboard ringkasan inventaris dan transaksi.
- CRUD kategori, lokasi penyimpanan, dan inventaris.
- Pengelolaan akun mahasiswa.
- Persetujuan atau penolakan pengajuan peminjaman.
- Pencatatan pengembalian sebagian atau penuh, kondisi alat, waktu aktual, dan catatan kerusakan.
- Laporan transaksi dan ekspor CSV.
- Pemeriksaan tanggungan serta konfirmasi status bebas laboratorium.

### Portal mahasiswa

- Pendaftaran dan login dengan email kampus.
- Melihat katalog dan ketersediaan inventaris.
- Mengajukan peminjaman dan melihat riwayat/status.
- Melihat jumlah unit yang sudah dikembalikan, sisa unit, kondisi, dan catatan yang dimasukkan admin.
- Mengunduh template DOCX surat bebas lab setelah admin mengonfirmasi kelayakan. Mahasiswa mengisi kolom kosong pada template resmi.

Surat tidak tersedia jika masih ada pengajuan yang menunggu atau peminjaman aktif, termasuk status pengembalian sebagian. Kelulusan mahasiswa sendiri tidak otomatis dianggap sebagai bukti bebas tanggungan.

## Teknologi

- PHP 8.3 atau lebih baru dan Laravel 13.
- MySQL (atau database lain yang didukung Laravel; `.env.example` bawaan memakai SQLite).
- Laravel Eloquent dan migrations untuk akses serta struktur database.
- Spatie Laravel Permission untuk role `admin` dan `mahasiswa`.
- Blade, Bootstrap 5, dan CSS kustom untuk tampilan utama; halaman login memakai Tailwind CSS melalui CDN.
- Vite untuk proses build aset frontend.

## Persyaratan

- PHP `^8.3` beserta ekstensi yang dibutuhkan Laravel.
- Composer.
- Node.js dan npm.
- MySQL jika menggunakan konfigurasi database MySQL.

## Instalasi lokal

1. Pasang dependency PHP:

   ```bash
   composer install
   ```

2. Buat file environment lokal.

   Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   macOS/Linux:

   ```bash
   cp .env.example .env
   ```

3. Atur `.env`. Untuk MySQL, buat database terlebih dahulu, lalu isi contohnya:

   ```dotenv
   APP_NAME=Inventra
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventra
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan nama database, username, dan password dengan komputer masing-masing. Jika memakai SQLite, pertahankan `DB_CONNECTION=sqlite` dari `.env.example` dan pastikan file database tersedia.

4. Buat application key, jalankan migration, dan isi data awal:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

   Seeder utama menyiapkan role, akun admin awal, serta data kategori, lokasi, dan inventaris contoh. Untuk menyegarkan role dan role admin saja, tersedia:

   ```bash
   php artisan db:seed --class=RoleSeeder
   ```

5. Pasang dependency frontend dan build aset:

   ```bash
   npm install
   npm run build
   ```

6. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

   Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

## Akses portal

| Portal | URL lokal | Akses |
| --- | --- | --- |
| Beranda | `/` | Publik |
| Login admin | `/admin/masuk` | Akun dengan role `admin` |
| Dashboard admin | `/admin` | Role `admin` |
| Login mahasiswa | `/mahasiswa/masuk` | Akun dengan role `mahasiswa` |
| Pendaftaran mahasiswa | `/mahasiswa/daftar` | Publik |
| Dashboard mahasiswa | `/mahasiswa` | Role `mahasiswa` |

Seeder lokal membuat akun admin awal `admin.lab@ptik.uns.ac.id` dengan password `password`. Ganti password ini sebelum aplikasi dipakai di lingkungan bersama atau produksi.

## Role dan keamanan akses

Model `User` menggunakan trait `HasRoles` dari Spatie. Route admin dilindungi middleware `auth` dan `role:admin`, sedangkan route mahasiswa menggunakan `auth` dan `role:mahasiswa`. Saat login, controller juga memeriksa role akun agar akun dari portal yang salah tidak bisa melanjutkan.

## Surat bebas laboratorium

1. Admin membuka data mahasiswa dan memeriksa riwayat serta status peminjaman.
2. Sistem menolak konfirmasi jika ada pengajuan menunggu atau peminjaman aktif/sebagian.
3. Admin mengonfirmasi kelayakan. Sistem menyimpan identitas mahasiswa, admin penerbit, nomor surat, dan waktu penerbitan.
4. Mahasiswa dapat mengunduh file `Template_Surat_Bebas_Lab.docx` asli dan mengisi bagian kosong sesuai prosedur laboratorium.

Template tidak dirender ulang agar tata letak dokumen resmi tetap utuh. Status penerbitan disimpan supaya dapat ditelusuri. Route unduh mahasiswa memeriksa kepemilikan surat.

## Pengujian

Jalankan seluruh feature dan unit test dengan:

```bash
php artisan test
```

Contoh cakupan pengujian yang tersedia meliputi CRUD lokasi, inventaris, persetujuan peminjaman, dashboard mahasiswa, dan halaman frontend.

## Struktur kode utama

```text
app/Http/Controllers/       Controller fitur admin dan mahasiswa
app/Http/Requests/          Validasi request
app/Models/                 Model Eloquent dan relasi
app/Support/                Konstanta/helper status peminjaman
database/migrations/        Struktur dan perubahan database
database/seeders/           Data awal dan role
resources/views/            Template Blade
routes/web.php              Route beranda dan admin
routes/mahasiswa.php        Route portal mahasiswa
tests/Feature/              Pengujian alur aplikasi
Template_Surat_Bebas_Lab.docx  Template surat resmi
```
