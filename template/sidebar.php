<nav class="sidebar">
<a href="<?= e($baseUrl) ?>/">Dashboard Praktikum 10</a>
<?php if (Auth::check()): ?>
    <a href="<?= e($baseUrl) ?>/dashboard/index">Dashboard Pengguna</a>
    <a href="<?= e($baseUrl) ?>/profile/index">Profil</a>
    <a href="<?= e($baseUrl) ?>/user/list">Data Barang</a>
    <a href="<?= e($baseUrl) ?>/user/add">Tambah Barang</a>
    <a href="<?= e($baseUrl) ?>/artikel/index">Daftar Artikel</a>
    <a href="<?= e($baseUrl) ?>/artikel/tambah">Tambah Artikel</a>
    <a href="<?= e($baseUrl) ?>/kategori/index">Kategori</a>
    <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?><a href="<?= e($baseUrl) ?>/admin/kelola">Kelola Admin</a><?php endif; ?>
    <a href="<?= e($baseUrl) ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= e($baseUrl) ?>/auth/login">Login</a>
    <a href="<?= e($baseUrl) ?>/auth/register">Registrasi</a>
    <a href="<?= e($baseUrl) ?>/artikel/index">Daftar Artikel</a>
<?php endif; ?>
<a href="<?= e($baseUrl) ?>/form_input.php">Form Dinamis</a>
<a href="<?= e($baseUrl) ?>/mobil.php">Class Mobil</a>
<a href="<?= e($baseUrl) ?>/mahasiswa.php">Class Mahasiswa</a>
<a href="<?= e($baseUrl) ?>/produk.php">Class Produk</a>
<a href="<?= e($baseUrl) ?>/user_oop.php">Form + Database</a>
<a href="<?= e($baseUrl) ?>/database_test.php">Uji Database OOP</a>
</nav>
