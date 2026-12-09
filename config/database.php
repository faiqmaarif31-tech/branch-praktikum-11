<?php
// Kompatibilitas file konfigurasi lama Praktikum 9. Koneksi utama sekarang dikelola class/Database.php.
require_once __DIR__ . '/../class/Database.php';
$db = new Database('latihan1');
$conn = $db->getConnection();
