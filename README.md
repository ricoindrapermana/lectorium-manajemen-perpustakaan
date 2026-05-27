# Lectorium - Manajemen Perpustakaan

Lectorium adalah aplikasi web CRUD sederhana untuk mengelola data perpustakaan. Project ini dibuat untuk tugas mata kuliah Pengembangan Portofolio.

## Fitur

- Login admin
- Dashboard statistik
- CRUD data buku
- CRUD data anggota
- CRUD data peminjaman
- Pencarian data buku, anggota, dan peminjaman
- Status peminjaman: Dipinjam dan Dikembalikan
- Logika stok otomatis
- Tampilan dashboard modern dengan sidebar
- Icon minimalis menggunakan Lucide Icons

## Login

Password default:

`admin`

## Data Awal

### Data Buku

- Violet Evergarden
- Josee, the Tiger and the Fish
- If Cats Disappeared from the World

### Data Anggota

- Rico Indra Permana - 230050116 - Bisnis Digital
- Anna Yamada - 230182001 - Bisnis Digital
- Lee Je-Hoon - 230741984 - Bisnis Digital

## Teknologi

- PHP Native
- MySQL
- HTML
- CSS
- Lucide Icons
- XAMPP

## Cara Menjalankan di XAMPP

1. Copy folder `lectorium_tanpa_petal_final` ke:

   `C:\xampp\htdocs\`

2. Jalankan XAMPP, lalu aktifkan:

   - Apache
   - MySQL

3. Buka browser dan akses:

   `http://localhost/phpmyadmin`

4. Import database:

   - Klik menu **Import**
   - Pilih file `database.sql`
   - Klik **Go**

5. Buka project di browser:

   `http://localhost/lectorium_tanpa_petal_final`

## Background Login

Untuk mengganti background login:

1. Siapkan gambar background.
2. Rename file menjadi salah satu nama berikut:
   - `background`
   - `background.jpg`
   - `background.jpeg`
   - `background.png`
   - `background.webp`
3. Simpan file tersebut ke folder:

   `assets`

Contoh:

`assets/background.jpg`

Jika file background tidak ada, sistem akan memakai background gradient default.

## Nama Database

`db_lectorium`

## Struktur Tabel

- `buku`
- `anggota`
- `peminjaman`


## Tanpa Petal

Versi ini menggunakan folder baru `lectorium_tanpa_petal_final` dan tidak memiliki ornamen petal/flower pada dashboard.

Akses project:

`http://localhost/lectorium_tanpa_petal_final`


## Tanggal dan Jam Realtime

Topbar dashboard menampilkan tanggal dan jam realtime dalam satu baris.
Jam diperbarui otomatis setiap detik menggunakan JavaScript.


## Login Shake Working

Halaman login dibuat ulang agar efek kesalahan kata sandi berjalan stabil:
- tidak ada box pesan error
- input Kata Sandi bergetar saat salah
- warna merah hilang otomatis setelah 1 detik
- warna merah hilang saat pengguna mulai mengetik ulang


## Update Data Anggota

Versi ini memperbarui data anggota:

- Anna Yamada: NIM `230182001`
- Lee Je-Hoon: NIM `230741984`

Jika database `db_lectorium` sudah pernah di-import sebelumnya, gunakan file:

`update_anggota.sql`

Import file tersebut melalui phpMyAdmin agar database lama ikut diperbarui tanpa perlu menghapus database.


## Sidebar Clean

Bagian `Project` dan menu `CRUD Web App` dihapus agar sidebar lebih rapi.
Menu `Keluar` dipindahkan ke bawah `Tentang Sistem` pada bagian Menu Utama.
