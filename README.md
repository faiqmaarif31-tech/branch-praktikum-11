# Lab10Web — Praktikum 10 dan Praktikum 11

Project ini merupakan kelanjutan base project Praktikum 10. Seluruh project lama dipertahankan: class `Form` dan `Database`, CRUD barang, artikel dan kategori, template, helper, front controller, serta routing whitelist. Praktikum 11 menambahkan autentikasi, registrasi, login, logout, session, profil, dan pembatasan hak akses.

## 1. Kebutuhan
- XAMPP/Laragon: Apache, PHP 8+, MySQL/MariaDB.
- Ekstensi PHP `mysqli` dan `fileinfo` aktif.
- Browser dan Visual Studio Code.

## 2. Instalasi
1. taruh folder `branch praktikum-11` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, jalankan `database/schema_praktikum10.sql` terlebih dahulu.
4. Setelah itu, pilih database `latihan_oop` dan jalankan `database/schema_praktikum11.sql` **satu kali saja**. Script ini menambahkan `password_hash` dan `role` ke tabel `users` yang sudah ada.
5. Periksa `config.php`. Konfigurasi bawaan XAMPP: host `localhost`, user `root`, password kosong. Database barang adalah `latihan1`; database artikel, kategori, dan autentikasi adalah `latihan_oop`.
6. Pastikan Apache mengaktifkan `mod_rewrite` dan konfigurasi direktori mengizinkan `.htaccess` (`AllowOverride All`). `.htaccess` memakai `RewriteBase /Lab10Web/`.
7. Buka `http://localhost/branch praktikum-11/`.

Jika nama folder diubah, sesuaikan `RewriteBase` di `.htaccess`. URL dibuat otomatis mengikuti nama folder project.

## 3. Struktur direktori utama
```text
Lab10Web/
├── .htaccess
├── config.php
├── index.php                       # front controller + routing whitelist + session
├── class/
│   ├── Database.php                # koneksi, CRUD, pencarian user, registrasi
│   ├── Form.php
│   └── Auth.php                    # pemeriksaan login dan role (BARU)
├── config/database.php
├── database/
│   ├── schema_praktikum10.sql
│   └── schema_praktikum11.sql      # migrasi kolom autentikasi (BARU)
├── helpers/functions.php
├── module/
│   ├── artikel/                    # modul Praktikum 10
│   ├── kategori/                   # modul Praktikum 10
│   ├── auth/                       # register.php, login.php, logout.php (BARU)
│   ├── dashboard/index.php         # dashboard setelah login (BARU)
│   ├── profile/index.php           # profil dari session (BARU)
│   └── admin/kelola.php            # contoh route khusus admin (BARU)
├── modules/user/                  # CRUD barang Praktikum 9
├── template/                      # header.php, sidebar.php, footer.php
├── views/                          # dashboard Praktikum 10 dan 404
├── assets/css/style.css
├── gambar/
└── file latihan Praktikum 10 lainnya
```

## 4. Skema database
Database `latihan_oop`, tabel `users`:

| Kolom | Tipe/peran |
|---|---|
| `id` | Primary key, auto increment |
| `nama` | Nama pengguna |
| `email` | Email pengguna, UNIQUE |
| `password_hash` | VARCHAR(255), hasil `password_hash()`; bukan password asli |
| `role` | VARCHAR(20), default `user`; admin ditetapkan manual |

Tabel `artikel` dan `kategori` dari Praktikum 10 tetap digunakan. Database `latihan1` dan tabel `data_barang` juga tetap dipakai oleh CRUD barang lama.

**Catatan akun Praktikum 10:** akun lama yang sudah ada sebelum kolom password dibuat akan memiliki `password_hash` kosong dan tidak bisa login. Buat akun baru melalui halaman registrasi. Jangan menyimpan password asli di database.

## 5. Daftar route
Semua route di bawah dapat dibuka menggunakan URL rewrite. Format panjang `index.php?page=...` juga didukung oleh front controller.

| Route | Fungsi / akses |
|---|---|
| `/` | Dashboard awal Praktikum 10 |
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login |
| `/auth/logout` | Logout dan menghapus session |
| `/dashboard/index` | Dashboard pengguna, wajib login |
| `/profile/index` | Profil nama, email, role dari session, wajib login |
| `/admin/kelola` | Contoh halaman khusus role `admin` |
| `/user/list` | Daftar barang |
| `/user/add`, `/user/edit`, `/user/delete` | Tambah/ubah/hapus barang, wajib login |
| `/artikel/index` | Daftar artikel |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | Perubahan artikel, wajib login |
| `/kategori/index` | Daftar kategori |
| `/kategori/tambah`, `/kategori/ubah`, `/kategori/hapus` | Perubahan kategori, wajib login |

Route yang tidak ada di whitelist, misalnya `/admin/rahasia`, harus menghasilkan HTTP 404.

Contoh URL panjang untuk pengujian tanpa URL rewrite:
- `http://localhost/branch praktikum-11/index.php?page=auth/register`
- `http://localhost/branch praktikum-11/index.php?page=auth/login`
- `http://localhost/branch praktikum-11/index.php?page=dashboard/index`
- `http://localhost/branch praktikum-11/index.php?page=profile/index`
- `http://localhost/branch praktikum-11/index.php?page=artikel/index`
- `http://localhost/branch praktikum-11/index.php?page=admin/kelola`

## 6. Alur autentikasi dan keamanan
1. Registrasi memvalidasi nama, email, panjang password minimal 8 karakter, dan konfirmasi password.
2. Email diperiksa agar tidak terdaftar sebelumnya.
3. Password disimpan menggunakan `password_hash($password, PASSWORD_DEFAULT)`.
4. Login mencari pengguna menggunakan prepared statement dan memeriksa hash dengan `password_verify()`.
5. Setelah login berhasil, session ID diregenerasi menggunakan `session_regenerate_id(true)`.
6. Session hanya menyimpan `id`, `nama`, `email`, dan `role`; password maupun hash tidak disimpan di session.
7. Route privat diperiksa di server menggunakan `Auth::requireLogin()`. Route admin juga menggunakan `Auth::requireRole('admin')`.
8. Logout mengosongkan data session, menghapus cookie session, lalu menjalankan `session_destroy()`.
9. Form registrasi tidak menyediakan pilihan role. Pengguna baru selalu memperoleh role `user`.

Untuk memberikan role admin pada akun uji yang sudah registrasi, jalankan di phpMyAdmin:
```sql
USE latihan_oop;
UPDATE users SET role = 'admin' WHERE email = 'alamat-email-admin@example.com';
```
Jangan membuat pilihan admin di form registrasi publik.

## 7. Skenario pengujian Praktikum 11
Lakukan pengujian pada browser dan ambil screenshot hasil yang benar-benar tampil.

| No. | Pengujian | Hasil yang diharapkan |
|---:|---|---|
| 1 | Buka `/auth/register` | Form registrasi tampil |
| 2 | Registrasi dengan data kosong/email salah | Validasi menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Konfirmasi password berbeda | Registrasi ditolak |
| 5 | Registrasi email yang sudah ada | Pesan email sudah terdaftar |
| 6 | Registrasi valid | Data tersimpan; password berupa hash |
| 7 | Login dengan password salah | Login ditolak dengan pesan umum |
| 8 | Login dengan data benar | Session dibuat dan dashboard terbuka |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Buka dashboard tanpa login | Dialihkan ke halaman login |
| 11 | Logout lalu buka dashboard | Session berakhir; akses ditolak |
| 12 | Buka route tak terdaftar `/admin/rahasia` | Router menampilkan 404 |
| 13 | Pengguna role `user` membuka `/admin/kelola` | Server menolak dengan 403 |
| 14 | Pengguna role `admin` membuka `/admin/kelola` | Halaman admin dapat dibuka |
| 15 | CRUD Praktikum 10 setelah login | Fitur lama tetap berjalan |

Periksa phpMyAdmin pada `latihan_oop.users`. Kolom `password_hash` harus berisi hash (umumnya diawali `$2y$` pada bcrypt atau format lain sesuai `PASSWORD_DEFAULT`), bukan password yang diketik.

## 8. Screenshot laporan
Sertakan screenshot:
1. Form registrasi.![alt text](<screenshot/Screenshot 2026-12-08 193113.png>)
2. Form login dan hasil login berhasil.![alt text](<screenshot/Screenshot 2026-12-08 192620.png>)
3. Dashboard pengguna.![alt text](<screenshot/Screenshot 2026-12-08 193916.png>)
4. Halaman profil. ![alt text](<screenshot/Screenshot 2026-12-08 193140.png>).
5. Hasil logout dan akses dashboard tanpa login.![alt text](<screenshot/Screenshot 2026-12-08 200648.png>)
6. Pengujian akses role user (403) dan admin.![alt text](<screenshot/Screenshot 2026-12-08 194458.png>)


## 9. Kendala umum dan solusi
- **Class Auth not found:** pastikan `require_once __DIR__ . '/class/Auth.php';` ada di `index.php` sebelum template dipanggil.
- **Headers already sent:** pastikan session dimulai di awal `index.php`, sebelum HTML/output; periksa spasi atau BOM sebelum `<?php`.
- **Login selalu gagal:** pastikan kolom `password_hash` dan `role` sudah dibuat pada database `latihan_oop`, lalu registrasikan akun baru.
- **Duplicate email:** gunakan email yang belum terdaftar atau login dengan akun tersebut.
- **Dashboard selalu mengarah ke login:** periksa apakah session aktif dan login berhasil; jangan membuka modul dashboard langsung melalui path file.
- **Route auth 404:** periksa whitelist di `index.php`, `RewriteBase /Lab10Web/`, `mod_rewrite`, dan `AllowOverride All`. Jika rewrite belum tersedia, gunakan URL panjang `index.php?page=...`.
- **403 pada route admin:** ini memang hasil yang benar untuk akun dengan role `user`; ubah role akun uji menjadi `admin` melalui phpMyAdmin untuk menguji akses admin.

## 10. File Praktikum 10 yang dipertahankan
Project tetap menyertakan latihan class/object Mobil, Mahasiswa, Produk; class library Form dan Database; integrasi Form-Database; CRUD barang, artikel, kategori; helper; template; routing whitelist; dan halaman 404 dari Praktikum 10.

## 11. Pengumpulan
Perbarui repository project yang sama. Sertakan seluruh file Praktikum 10 dan tambahan Praktikum 11, screenshot pengujian, serta laporan praktikum. Kirim URL repository melalui e-learning sesuai instruksi dosen.
