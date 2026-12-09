-- Jalankan SETELAH database/schema_praktikum10.sql.
-- Jalankan script ini SATU KALI pada database latihan_oop.
USE latihan_oop;

-- Kolom password_hash default kosong untuk akun lama Praktikum 10.
-- Akun lama tidak dapat login sampai pemilik akun melakukan registrasi ulang
-- dengan email baru atau administrator menyiapkan hash password yang sah.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '' AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- Pastikan email unik (sudah dibuat pada schema Praktikum 10).
-- Role admin hanya diberikan manual melalui phpMyAdmin, bukan dari form publik.
-- Contoh setelah akun admin berhasil registrasi:
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
