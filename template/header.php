<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Lab10Web', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css"></head>
<body><div class="container"><header><h1>Aplikasi PHP OOP dan Framework Modular</h1><p>Praktikum 10 dan 11 — CRUD, Autentikasi, dan Manajemen Sesi</p></header>
<div class="layout"><aside><?php include __DIR__ . '/sidebar.php'; ?></aside><main>
