<?php Auth::requireLogin(); $user = Auth::user(); ?>
<section><h2>Profil Pengguna</h2><table><tr><th>Nama</th><td><?= e((string)$user['nama']) ?></td></tr><tr><th>Email</th><td><?= e((string)$user['email']) ?></td></tr><tr><th>Role</th><td><?= e((string)$user['role']) ?></td></tr></table></section>
