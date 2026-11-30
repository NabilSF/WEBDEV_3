# Project Brief — Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer PTIK UNS

## 1. Ringkasan
Bangun aplikasi web **Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer PTIK UNS** menggunakan Laravel, MySQL, Blade, HTML/CSS, JavaScript secukupnya, Laravel Validation/Form Request, dan Spatie Laravel Permission. Aplikasi dikerjakan berkelompok dan berkelanjutan: tahap UTS membangun fondasi, tahap UAS melanjutkan repository yang sama menjadi sistem peminjaman/pengembalian yang lengkap.

**Jangan membangun ulang proyek saat masuk tahap UAS.** Pertahankan repository, database, struktur, dan riwayat Git yang sama.

## 2. Tim dan pembagian tanggung jawab
- **Project Leader (saya):** koordinasi, perencanaan, integrasi frontend/backend, review, setup Gitflow, Spatie/role, testing, debugging, dokumentasi, serta kontribusi coding frontend/backend yang disepakati.
- **Ratna — Frontend:** layout dan komponen Blade, styling CSS/Bootstrap, responsive UI, halaman/form/tabel, UI dashboard dan halaman fitur.
- **Vanessa — Backend:** migration, model, relasi, controller, CRUD, Form Request, query, dan aturan bisnis backend.
- Pembagian dapat disesuaikan, tetapi tiap anggota harus memiliki task coding yang jelas dan kontribusi dapat dilacak lewat commit.

## 3. Stack wajib dan batasan
- Laravel (gunakan versi yang kompatibel dengan environment tim; periksa versi PHP/Composer sebelum setup).
- MySQL/MariaDB dari Laragon.
- Blade sebagai template frontend.
- HTML, CSS, Bootstrap 5 (disarankan agar UI konsisten dan cepat), dan JavaScript secukupnya.
- SourceTree wajib untuk clone, branch, commit, pull, push, dan merge.
- GitHub atau GitLab sebagai remote repository.
- Gitflow: `main`, `develop`, dan branch `feature/*`; `release/*` dan `hotfix/*` hanya bila diperlukan.
- Spatie Laravel Permission wajib untuk role.
- Laravel server-side validation wajib pada semua form; Form Request Validation wajib untuk operasi utama.
- Jangan menambahkan React/Vue, API-only architecture, atau framework CSS tambahan kecuali tim dan instruksi mata kuliah menyetujui.
- Jangan commit `.env`, kredensial, file cache, atau data pribadi/secrets.

## 4. Tujuan produk
Sistem membantu admin/asisten laboratorium mengelola:
- Inventaris dan kondisi alat.
- Kategori inventaris.
- Lokasi penyimpanan.
- Pengajuan peminjaman.
- Persetujuan/penolakan.
- Pengembalian penuh maupun sebagian.
- Riwayat transaksi dan laporan.
- Minimal satu fitur pengayaan UAS yang berfungsi.

## 5. Pengguna dan role
Peminjam (mahasiswa dan dosen/staf) dapat mengajukan peminjaman melalui formulir publik tanpa diwajibkan memiliki akun.

Pengguna internal wajib login untuk halaman pengelolaan. Tentukan role sesuai kebutuhan, misalnya:
- `admin`
- `aslab`

Role contoh; kelompok boleh menyesuaikan. Gunakan Spatie Laravel Permission, seeder untuk role, trait `HasRoles` pada model User, serta pemeriksaan akses di server (route/controller/middleware). Uji akses langsung URL untuk pengguna tanpa login dan role yang tidak sesuai.

## 6. Scope UTS — Fondasi (implementasikan terlebih dahulu)
### Wajib
1. Setup Laravel dan MySQL; aplikasi dapat dijalankan dari README.
2. Routing, Controller, Model, Blade.
3. CRUD kategori.
4. CRUD lokasi penyimpanan.
5. CRUD inventaris.
6. Relasi inventaris dengan kategori dan lokasi.
7. Atribut kondisi alat.
8. Laravel Form Request Validation untuk CRUD utama.
9. Pencarian berdasarkan kode, nama, dan kategori.
10. UI dasar, konsisten, responsif, dan pesan status.
11. Remote repository dan SourceTree.
12. Gitflow dasar: `main`, `develop`, `feature/*`, merge ke `develop`.
13. Konfigurasi awal Spatie dan role yang ditentukan.
14. README setup serta backlog proyek `.docx` (dokumen backlog dapat dibuat terpisah).

### Inventaris minimal
- Kode alat unik.
- Nama alat.
- Kategori.
- Lokasi penyimpanan.
- Deskripsi.
- Jumlah total (integer positif).
- Kondisi: `Baik`, `Rusak Ringan`, `Rusak Berat`, `Dalam Perbaikan`.
- Foto dapat direncanakan untuk UAS, tidak perlu menjadi prioritas UTS kecuali tim memilih implementasi awal.

### Ketentuan kategori dan lokasi
- CRUD.
- Validasi field wajib.
- Jangan mengizinkan penghapusan data kategori/lokasi yang masih digunakan; gunakan penanganan yang aman dan pesan yang jelas.

### Ketentuan inventaris
- CRUD atau penonaktifan jika terkait transaksi aktif (aturan transaksi aktif dikembangkan pada UAS).
- Kode unik.
- Search kode/nama/kategori.
- Jumlah harus integer positif.
- Kondisi harus dari pilihan yang disediakan.
- Relasi kategori/lokasi harus valid.

## 7. Scope UAS — Lanjutan dari repository UTS
1. Login pengguna internal dan proteksi halaman.
2. Inventaris dengan foto, filter, pagination, dan informasi stok/ketersediaan.
3. Form pengajuan peminjaman untuk mahasiswa dan dosen/staf.
4. Transaksi dapat berisi beberapa jenis alat dan jumlah berbeda.
5. Persetujuan/penolakan oleh pengguna internal berwenang; catat alasan penolakan.
6. Cek stok ketika approval; tidak boleh stok negatif atau alokasi ganda.
7. Pengembalian mencatat waktu, jumlah, kondisi, dan catatan kerusakan.
8. Pengembalian sebagian; transaksi tetap aktif jika ada item yang belum kembali.
9. Jumlah pengembalian tidak boleh lebih dari jumlah yang masih dipinjam.
10. Riwayat transaksi.
11. Laporan inventaris dan peminjaman dengan filter.
12. Minimal satu fitur pengayaan yang benar-benar berfungsi.
13. Pengujian fungsional oleh tim.
14. README final, backlog, dokumen pengujian, video demo, dan bukti SourceTree/Gitflow.
15. Spatie role dan Form Request Validation pada fitur utama.

## 8. Fitur pengayaan
Pilih satu yang realistis untuk tim, prioritaskan yang bisa diselesaikan dan diuji:
- Dashboard statistik.
- Ekspor CSV/PDF.
- QR code inventaris.
- Log aktivitas.
- Notifikasi email.
- Pemeliharaan alat.
- Generate Surat Keterangan Bebas Laboratorium (opsi lebih kompleks; harus menggunakan template resmi dari asisten, cek tanggungan, konfirmasi pengguna berwenang, PDF, dan catatan penerbitan).

Rekomendasi awal untuk tim kecil: **dashboard statistik atau ekspor CSV**; jangan memilih fitur kompleks sebelum fitur wajib stabil.

## 9. Rancangan database
### Tahap UTS
- `users`
- `categories`
- `locations`
- `inventories`
- tabel Spatie (role/permission dan pivot yang dihasilkan package)

Relasi:
- Category `hasMany` Inventory.
- Location `hasMany` Inventory.
- Inventory `belongsTo` Category.
- Inventory `belongsTo` Location.

Kolom inventaris yang disarankan:
- `id`
- `code` (unique)
- `name`
- `category_id` (foreign key)
- `location_id` (foreign key)
- `description` (nullable)
- `quantity` (integer; min 1 saat input inventaris awal)
- `condition` (enum/string dengan pilihan kondisi)
- `is_active` (opsional, jika ingin penonaktifan)
- timestamps

### Tahap UAS
Tambahkan tabel sesuai kebutuhan dan migration terpisah:
- `loans` — data transaksi dan identitas peminjam
- `loan_details` — daftar alat dan jumlah per transaksi
- `loan_returns` — proses pengembalian
- `loan_return_details` — item, jumlah, kondisi, dan catatan pada pengembalian
- `clearance_letters` — opsional jika memilih fitur surat bebas lab

Satu transaksi memiliki banyak detail; satu transaksi dapat memiliki beberapa proses pengembalian. Pertimbangkan pemisahan stok total, stok siap dipinjam, stok sedang dipinjam, dan stok tidak layak. Kondisi dan ketersediaan adalah dua hal berbeda. Rancang dengan hati-hati agar jumlah rusak/dalam perbaikan tidak dianggap stok siap dipinjam. Hindari membuat seluruh tabel UAS di awal jika tahap UTS belum selesai; tetapi desain UTS harus dapat diperluas.

## 10. Alur peminjaman UAS
1. Peminjam mengisi formulir publik.
2. Server memvalidasi identitas, kontak, tanggal, tujuan, dan minimal satu item.
3. Status awal `Menunggu Persetujuan`.
4. Admin/aslab meninjau pengajuan.
5. Approve: cek ulang stok dalam database transaction (gunakan locking jika relevan), alokasi stok konsisten, dan status diperbarui.
6. Reject: alasan penolakan wajib disimpan.
7. Pengembalian dicatat per item dan jumlah; kondisi setelah digunakan dan catatan kerusakan disimpan.
8. Pengembalian sebagian diperbolehkan. Status transaksi tetap aktif sampai semua item kembali.
9. Item rusak atau dalam perbaikan tidak masuk stok siap dipinjam.
10. Riwayat dan laporan menampilkan informasi transaksi serta pengembalian.

## 11. UI/UX guidance
Buat admin dashboard modern, profesional, bersih, dan cocok untuk laboratorium/lingkungan akademik:
- Desktop-first tetapi responsive untuk tablet/mobile.
- Palet warna: navy/blue sebagai primary, latar netral terang, aksen teal/green untuk status sukses; warna status warning/error seperlunya.
- Sidebar kiri dengan navigasi dan ikon sederhana; topbar berisi judul halaman, breadcrumb bila berguna, profil/role.
- Dashboard UTS: kartu ringkasan kategori, lokasi, inventaris, total unit, dan status kondisi; tabel inventaris terbaru; quick actions.
- CRUD: tabel dengan search, filter, pagination; tombol tambah; form jelas; dialog konfirmasi untuk tindakan destruktif; empty state; error/validation state; toast/flash message.
- Gunakan layout Blade reusable: `layouts/app.blade.php`, partial sidebar/topbar, komponen card/table/form jika praktis.
- Jangan membuat UI dekoratif yang tidak terhubung. Semua tombol/aksi yang ditampilkan harus memiliki fungsi nyata atau diberi penanda jelas sebagai fitur belum tersedia.
- Hindari lorem ipsum untuk konten utama. Gunakan data contoh realistis berbahasa Indonesia.
- Accessibility dasar: label form, kontras, focus state, pesan error yang jelas.
- Jangan menambahkan fitur di luar scope yang mengganggu fokus.

## 12. Arsitektur dan coding rules
- Ikuti Laravel MVC.
- Route names konsisten, contoh `categories.index`, `inventories.store`.
- Gunakan resource routes untuk CRUD bila sesuai.
- Controller tetap ringkas; logic berulang/business logic jangan menumpuk.
- Gunakan Form Request (`StoreInventoryRequest`, `UpdateInventoryRequest`, dan sejenisnya).
- Eloquent relationships, mass assignment `fillable`/`guarded` yang aman.
- Validasi server-side; client-side hanya membantu UX.
- Gunakan pagination untuk daftar data besar saat diperlukan.
- Gunakan database transaction untuk operasi multi-table/stock.
- Berikan pesan validation dan flash message berbahasa Indonesia.
- Gunakan migrations dan seeders; jangan mengandalkan edit database manual agar anggota lain bisa reproduksi.
- Jangan hardcode kredensial.
- Jangan mengubah/menghapus file atau konfigurasi anggota tanpa koordinasi.
- Hindari dependency tambahan kecuali ada alasan, kompatibilitas, dan persetujuan tim.
- Sebelum mengimplementasikan fitur, periksa file, struktur, versi Laravel, dan kode yang sudah ada. Jangan menimpa proyek existing atau membuat project kedua.

## 13. Gitflow dan kontribusi
- `main`: stabil.
- `develop`: integrasi.
- `feature/<nama-fitur>`: tugas individual.
- `release/<versi>` dan `hotfix/<nama>` hanya jika dibutuhkan.
- Buat feature branch dari `develop`, commit kecil dan deskriptif, push, review, lalu merge ke `develop`.
- Jangan commit `.env`.
- Contoh commit: `feat: add inventory CRUD`, `fix: prevent duplicate inventory code`, `style: refine inventory table`, `docs: update setup guide`.
- Jangan melakukan force push, reset destructive, atau merge otomatis tanpa review/konfirmasi.
- Jaga perubahan tetap scoped; jangan mengubah fitur milik anggota lain secara tidak perlu.
- Jika ada conflict, jelaskan file dan opsi resolusi; jangan memilih perubahan secara diam-diam.

## 14. Urutan implementasi / milestone
### Milestone 0 — Audit environment dan setup
- Periksa versi PHP, Composer, Laravel, Node/NPM jika digunakan, dan MySQL dari Laragon.
- Buat/konfirmasi repository.
- Pastikan project berjalan pada mesin leader.
- Setup branch main/develop.
- Dokumentasikan langkah clone dan setup.

### Milestone 1 — Fondasi
- Layout Blade.
- Migration category/location/inventory.
- Model dan relationships.
- Seeder role Spatie dan data contoh.
- Test migration pada database fresh.

### Milestone 2 — CRUD kategori dan lokasi
- Index/create/edit/delete.
- Validation.
- Flash messages.
- Proteksi penghapusan data yang sedang digunakan.

### Milestone 3 — CRUD inventaris
- Index/create/edit/delete atau deactivate.
- Unique code.
- Relasi kategori/lokasi.
- Kondisi.
- Search kode/nama/kategori.
- UI dan validasi.

### Milestone 4 — Integrasi UTS
- Merge feature ke develop.
- Uji seluruh alur.
- Fix bugs.
- README, backlog DOCX, dan bukti SourceTree/Gitflow.

### Milestone 5 — UAS authentication & inventory
- Auth internal.
- Proteksi route.
- Spatie role enforcement.
- Foto, filter, pagination, ketersediaan.

### Milestone 6 — Loan workflow
- Form public loan.
- Multi-item.
- Approval/rejection.
- Stock-safe allocation.
- Returns, partial returns, item condition.

### Milestone 7 — History, reports, enrichment
- History.
- Filter reports.
- Fitur enrichment.
- Functional testing.
- README final, backlog, test document, demo video.

## 15. Testing checklist
### UTS
- Kategori valid tersimpan.
- Kategori kosong ditolak.
- Lokasi valid tersimpan.
- Inventaris valid tersimpan.
- Kode duplikat ditolak.
- Quantity 0/negatif ditolak.
- Category/location invalid ditolak.
- Edit/update berfungsi.
- Delete data yang digunakan ditolak atau ditangani aman.
- Search kode/nama/kategori bekerja.
- Migration dan seeder bisa dijalankan pada database fresh.

### UAS
- Akses halaman internal tanpa login ditolak.
- Role tidak sesuai ditolak di server.
- Form peminjaman invalid ditolak.
- Tanggal pengembalian rencana tidak lebih awal dari tanggal pinjam.
- Jumlah peminjaman positif.
- Multi-item tersimpan dalam transaksi yang sama.
- Stok tidak cukup tidak dapat di-approve.
- Approval tidak membuat stok negatif atau double allocation.
- Rejection menyimpan alasan.
- Partial return menjaga transaksi tetap aktif.
- Return tidak melebihi sisa pinjaman.
- Item rusak tidak masuk stok siap pinjam.
- Filter laporan bekerja.
- Fitur enrichment diuji.
- File upload (jika dipakai) memvalidasi tipe dan ukuran.

## 16. Dokumentasi deliverables
### UTS
- Source code Laravel yang dapat dijalankan.
- Repository URL.
- README: requirements, setup, `.env`, database, migrate/seed, run.
- Backlog `.docx`.
- Bukti testing CRUD, validation, search.
- Screenshot SourceTree: branch, commit, merge, kontribusi.
- Konfigurasi awal Spatie dan role.

### UAS
- Source code final di repository yang sama.
- README final.
- Backlog `.docx`.
- Functional test document: scenario, steps, expected result, actual result, status.
- Video demo dan URL.
- Bukti SourceTree/Gitflow, Spatie, Form Request.
- Jika memilih surat bebas lab: template resmi, pemeriksaan tanggungan, PDF, catatan penerbitan.

## 17. Instruksi untuk coding agent
1. Mulai dengan audit project; jangan mengasumsikan project kosong.
2. Tampilkan ringkasan keadaan project dan rencana task sebelum perubahan besar.
3. Kerjakan satu milestone atau task kecil per sesi.
4. Jangan membuat seluruh fitur UAS saat target UTS belum selesai.
5. Untuk setiap task, identifikasi file yang akan dibuat/diubah.
6. Implementasikan, lalu jalankan lint/test/migration yang relevan.
7. Laporkan perubahan file, perintah yang dijalankan, hasil tes, masalah, dan task berikutnya.
8. Jangan menyatakan task selesai jika belum diuji.
9. Jangan melakukan tindakan Git destruktif, force push, reset, atau merge tanpa persetujuan eksplisit.
10. Jangan membuat secrets, kredensial, atau data pribadi palsu yang tampak nyata.
11. Gunakan bahasa Indonesia untuk dokumentasi dan UI.
12. Pertahankan code style Laravel yang konsisten dan jelaskan bagian penting agar anggota tim dapat belajar dan mempersiapkan wawancara/live coding.
