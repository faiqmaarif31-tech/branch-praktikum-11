<?php
$pesan = '';
if (Auth::check()) { header('Location: ' . $baseUrl . '/dashboard/index'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? '')); $password = (string)($_POST['password'] ?? '');
    try {
        $db = new Database('latihan_oop'); $user = $db->findUserByEmail($email);
        if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$user['id'], 'nama' => $user['nama'], 'email' => $user['email'], 'role' => $user['role']];
            header('Location: ' . $baseUrl . '/dashboard/index'); exit;
        }
        $pesan = 'Email atau password tidak sesuai.';
    } catch (Throwable $e) { error_log($e->getMessage()); $pesan = 'Terjadi kesalahan saat login. Periksa konfigurasi database.'; }
}
?>
<section class="auth-card"><h2>Login</h2>
<?php if ($pesan !== ''): ?><p class="error"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" action="<?= e($baseUrl) ?>/auth/login"><label>Email</label><input type="email" name="email" required value="<?= e((string)($_POST['email'] ?? '')) ?>"><label>Password</label><input type="password" name="password" required><button type="submit">Login</button></form>
<p>Belum punya akun? <a href="<?= e($baseUrl) ?>/auth/register">Registrasi</a></p></section>
