<?php
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $konfirmasi = (string)($_POST['konfirmasi'] ?? '');
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $pesan = 'Nama dan email yang valid wajib diisi.';
    elseif (strlen($password) < 8) $pesan = 'Password minimal 8 karakter.';
    elseif ($password !== $konfirmasi) $pesan = 'Konfirmasi password tidak sama.';
    else {
        try {
            $db = new Database('latihan_oop');
            if ($db->findUserByEmail($email)) $pesan = 'Email sudah terdaftar.';
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash) ? 'Registrasi berhasil. Silakan login.' : 'Registrasi gagal.';
            }
        } catch (Throwable $e) { error_log($e->getMessage()); $pesan = 'Terjadi kesalahan pada proses registrasi. Pastikan database Praktikum 11 sudah disiapkan.'; }
    }
}
?>
<section class="auth-card"><h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ''): ?><p class="<?= str_contains($pesan, 'berhasil') ? 'message' : 'error' ?>"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" action="<?= e($baseUrl) ?>/auth/register">
<label>Nama</label><input type="text" name="nama" maxlength="100" required value="<?= e((string)($_POST['nama'] ?? '')) ?>">
<label>Email</label><input type="email" name="email" maxlength="120" required value="<?= e((string)($_POST['email'] ?? '')) ?>">
<label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required>
<label>Konfirmasi Password</label><input type="password" name="konfirmasi" minlength="8" required>
<button type="submit">Daftar</button></form><p>Sudah punya akun? <a href="<?= e($baseUrl) ?>/auth/login">Login</a></p></section>
