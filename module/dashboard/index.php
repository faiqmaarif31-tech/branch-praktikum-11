<?php $user = Auth::user(); ?>
<section><h2>Dashboard Pengguna</h2><p>Selamat datang, <strong><?= e((string)$user['nama']) ?></strong>.</p><p>Email: <?= e((string)$user['email']) ?></p><p>Role: <?= e((string)$user['role']) ?></p><p>Anda berhasil login. Session akan tetap aktif selama belum logout.</p><p><a class="button" href="<?= e($baseUrl) ?>/profile/index">Lihat Profil</a></p></section>
