# KasHIMTI — Sistem Informasi Manajemen Kas Organisasi

Aplikasi web berbasis **Laravel 12** untuk mengelola keuangan kas bulanan **Himpunan Mahasiswa Teknik Informatika (HIMTI) Universitas Pamulang**. Proyek ini dibuat sebagai Tugas Projek Akhir mata kuliah **Pemrograman Web 2 (22TIF0433)**.

- **Nama:** Arya Destian
- **NIM:** 231011400949
- **Kelas:** 07TPLP023
- **Dosen Pengampu:** Jaka Sutresna, S.Kom., M.Kom.

## Fitur Utama

1. **Pengaturan Nominal Kas & Generate Tagihan Otomatis:** Admin/Bendahara menentukan nominal kas per bulan dan sistem membuat tagihan untuk seluruh anggota aktif.
2. **Deteksi Tunggakan Otomatis:** Sistem mendeteksi tagihan yang belum dibayar per anggota per bulan (termasuk tunggakan bulan sebelumnya) dan menampilkannya di dashboard anggota maupun admin.
3. **Pembayaran Multi-Metode & Upload Bukti:** Anggota dapat memilih metode **Transfer Bank**, **QRIS**, atau **Virtual Account**, lalu mengunggah bukti bayar untuk diverifikasi admin.
4. **Status Tagihan Terstruktur:** `Belum bayar`, `Menunggu verifikasi`, dan `Lunas`.
5. **Laporan Saldo Bulanan Berkesinambungan:** Menampilkan saldo awal (otomatis diambil dari saldo akhir bulan sebelumnya), pemasukan kas anggota, pemasukan lain, total pengeluaran, saldo akhir, serta daftar anggota lunas dan menunggak. Dapat difilter per bulan serta diekspor ke **PDF (DomPDF)** dan **Excel (Laravel Excel)**.
6. **Rincian Pengeluaran & Bukti Nota:** Setiap pengeluaran dicatat per item (tanggal, kategori, keterangan, nominal, bukti nota) dan ditampilkan per item beserta subtotal per kategori di laporan bulanan.

## Langkah Instalasi

1. Clone repositori ini dan masuk ke direktori proyek:
   ```bash
   git clone <url-repositori-github-anda> kas-himti
   cd kas-himti
   ```
2. Install dependensi PHP melalui Composer:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database MySQL/MariaDB:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database baru bernama `kas_himti` di MySQL/MariaDB, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
   *(Alternatif: Anda juga dapat mengimpor file `database/kas_himti.sql` secara langsung.)*
5. Buat symbolic link untuk folder penyimpanan bukti pembayaran dan nota:
   ```bash
   php artisan storage:link
   ```
6. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Login Contoh

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin / Bendahara** | Arya Destian | `bendahara@himti.test` | `password123` |
| **Anggota** | Budi Santoso | `budi@himti.test` | `password123` |
| **Anggota** | Siti Rahmawati | `siti@himti.test` | `password123` |
| **Anggota** | Dimas Pratama | `dimas@himti.test` | `password123` |
