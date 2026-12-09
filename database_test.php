<?php
require_once __DIR__.'/class/Database.php';
$message=''; $users=[];
try { $db=new Database('latihan_oop'); $message='Koneksi database latihan_oop berhasil.'; $users=$db->getAllUsers(); }
catch(Throwable $e) { $message='Koneksi belum berhasil: '.htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8'); }
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Uji Database OOP</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="container"><h1>Uji Class Database</h1><p><?= $message ?></p><h2>Data Users</h2><?php if($users): ?><table><tr><th>ID</th><th>Nama</th><th>Email</th></tr><?php foreach($users as $user): ?><tr><td><?=htmlspecialchars((string)$user['id'])?></td><td><?=htmlspecialchars($user['nama'])?></td><td><?=htmlspecialchars($user['email'])?></td></tr><?php endforeach; ?></table><?php else: ?><p>Belum ada data atau tabel users belum dibuat.</p><?php endif; ?><p><a href="index.php">Kembali</a></p></div></body></html>
