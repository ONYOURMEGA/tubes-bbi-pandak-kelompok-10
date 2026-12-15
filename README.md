# Sistem Informasi Pencatatan Kegiatan Produksi Benih Ikan BBI Pandak

Aplikasi web untuk mencatat dan memantau empat tahap produksi benih ikan air tawar di **Balai Benih Ikan (BBI) Pandak**, Desa Pandak, Kecamatan Baturraden, Kabupaten Banyumas, Jawa Tengah.

Proyek ini dikerjakan oleh **Kelompok 10** sebagai Tugas Besar mata kuliah Pengembangan Aplikasi Website (PAW).

## Latar belakang

Data kegiatan produksi di BBI Pandak tersebar per tahap sehingga riwayat satu siklus produksi (dari induk sampai panen) sulit ditelusuri, rekap laporan memakan waktu, dan data acuan seperti jenis ikan dan kolam belum seragam. Sistem ini memusatkan pencatatan tersebut dan menyajikan ringkasan serta laporan yang dapat dicetak.

Sistem ini mendukung SDGs nomor 9 (Industri, Inovasi, dan Infrastruktur) dan nomor 12 (Konsumsi dan Produksi yang Bertanggung Jawab).

## Fitur

**Untuk Petugas Produksi dan Admin**

- Login dan logout dengan pembatasan akses berdasarkan role
- Dashboard: jumlah kegiatan per proses, grafik produksi per bulan, dan kegiatan terbaru
- Pencatatan empat kegiatan produksi (tambah, ubah, hapus, cari, urutkan, pagination):
  - Seleksi dan persiapan induk
  - Pemijahan ikan
  - Pemeliharaan dan pembesaran benih
  - Panen benih
- Validasi isian form dan notifikasi hasil proses
- Pencatatan pengguna dan waktu input pada setiap data kegiatan
- Laporan kegiatan produksi berdasarkan periode dan jenis kegiatan, dengan cetak PDF dan ekspor Excel
- Pengaturan akun: ubah nama lengkap dan ganti password

**Khusus Admin**

- Data master jenis ikan dan kolam (dengan pencegahan duplikasi dan penolakan hapus data yang sedang dipakai)
- Kelola pengguna: tambah akun, ubah data dan role, nonaktifkan akun, reset password

**Di luar cakupan:** pemasaran dan distribusi benih, transaksi penjualan, pengadaan barang, pengelolaan keuangan, dan pengendalian peralatan kolam otomatis.

## Peran pengguna

| Peran | Hak akses |
|---|---|
| Petugas Produksi | Mengelola data empat kegiatan produksi, melihat dashboard, mencetak laporan, mengatur akun sendiri |
| Admin | Semua hak Petugas Produksi, ditambah mengelola data master (jenis ikan, kolam) dan pengguna |

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel
- MySQL
- Bootstrap 5 dan Bootstrap Icons (via CDN)
- Chart.js (grafik dashboard)
- barryvdh/laravel-dompdf (cetak PDF)
- maatwebsite/excel (ekspor Excel)
- Git dan GitHub, Laragon (lingkungan pengembangan)

## Instalasi (lingkungan lokal)

### Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- MySQL (sudah termasuk di Laragon)
- Git

### Langkah

1. Clone repository:

   ```
   git clone https://github.com/<akun>/tubes-bbi-pandak-kelompok-10.git
   cd tubes-bbi-pandak-kelompok-10
   ```

2. Pasang dependensi:

   ```
   composer install
   ```

3. Salin file environment dan buat kunci aplikasi:

   ```
   copy .env.example .env
   php artisan key:generate
   ```

   (Di Linux atau macOS gunakan `cp .env.example .env`.)

4. Buat database kosong bernama `bbi_pandak` (lewat HeidiSQL atau phpMyAdmin), lalu sesuaikan `.env`:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bbi_pandak
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi dan seeder:

   ```
   php artisan migrate:fresh --seed
   ```

6. Jalankan aplikasi:

   ```
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Jika memakai Laragon, aplikasi juga dapat diakses di `http://<nama-folder>.test`.

### Akun contoh (hanya untuk pengembangan)

| Username | Password | Role |
|---|---|---|
| `admin` | `admin12345` | Admin |
| `petugas` | `petugas12345` | Petugas Produksi |

> Seeder juga membuat data contoh 6 bulan terakhir untuk menguji dashboard dan laporan. **Jangan menjalankan seeder ini di server produksi.** Lihat bagian Deploy.

## Struktur proyek

```
app/
  Http/Controllers/     Controller tiap modul
  Http/Middleware/      CekRole (pembatasan akses per role)
  Models/               KegiatanProduksi (kelas induk), SeleksiInduk, Pemijahan,
                        Pemeliharaan, Panen, JenisIkan, Kolam, User
  Exports/              LaporanExport (ekspor Excel)
database/
  migrations/           Struktur tabel
  seeders/              Akun, data master, dan data contoh
resources/views/
  layouts/admin.blade.php   Layout utama (sidebar dan navbar)
  components/               Komponen bersama (th-urut)
routes/
  web.php               Login, logout, dan pemuat otomatis routes/modul/*
  modul/                File route per modul (satu file per bagian pekerjaan)
```

### Model data

`KegiatanProduksi` adalah kelas induk (abstract) yang diwarisi `SeleksiInduk`, `Pemijahan`, `Pemeliharaan`, dan `Panen`. Kelas induk menangani relasi jenis ikan, pencarian, pengurutan, serta pencatatan pengguna dan waktu input (`created_by`, `updated_by`).

## Pembagian tugas kelompok

| Anggota | Bagian |
|---|---|
| Gerard Pamungkas Agierta Putra/109062500127 | Fondasi (database, model, layout), login dan logout, pembatasan role, kelola akun |
| Mega Nur Khasanah/109062500034| Data master (jenis ikan, kolam), kelola pengguna, dashboard |
| Aurelia Reja Azzahra/109062500078 | Seleksi induk dan pemijahan |
| Hasya Fakhrurrafif/10906230019| Laporan PDF dan Excel, pemeliharaan, panen |


## Alur kerja Git

- Cabang `main` hanya berisi kode yang sudah diuji dan berjalan.
- Setiap anggota bekerja di cabangnya sendiri, misalnya `anggota2/data-master`.
- Sebelum mulai bekerja: `git checkout main`, `git pull`, pindah ke cabang sendiri, lalu `git merge main`.
- Setelah fitur selesai, push cabang dan buka Pull Request untuk ditinjau anggota lain sebelum di-merge ke `main`.
- Perubahan struktur database selalu lewat **migration baru**. Jangan mengedit migration yang sudah di-merge, dan jangan mengubah tabel langsung di phpMyAdmin.
- File `.env` tidak pernah di-commit. Database tiap anggota bersifat lokal dan dibuat dari migration dan seeder yang sama.

## Deploy

1. Siapkan server dengan PHP 8.3 atau lebih baru, MySQL, Composer, dan Apache atau Nginx, serta domain.
2. Ambil kode, lalu `composer install --no-dev --optimize-autoloader`.
3. Arahkan document root ke folder `public`.
4. Salin `.env.example` menjadi `.env`, lalu atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan koneksi database.
5. Jalankan `php artisan key:generate` dan `php artisan migrate --force`.
6. **Jangan** menjalankan seeder lengkap. Buat akun Admin pertama lewat Tinker dengan password kuat:

   ```
   php artisan tinker
   App\Models\User::create(['nama_lengkap' => 'Admin BBI', 'username' => 'admin', 'password' => 'GantiDenganPasswordKuat1', 'role' => 'admin']);
   ```

7. Jalankan `php artisan config:cache`, `php artisan route:cache`, dan `php artisan view:cache`.
8. Aktifkan HTTPS dan jadwalkan cadangan database harian.

## Dokumentasi perancangan

Analisis kebutuhan (use case, activity diagram), desain sistem (sequence diagram, class diagram, component diagram, deployment diagram), dan kebutuhan non-fungsional tercantum dalam laporan Tugas Besar kelompok.

## Lisensi

Proyek ini dibuat untuk keperluan akademik.