<?php
declare(strict_types=1);

// Session harus dimulai sebelum template atau output HTML apa pun.
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
ob_start();
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

$scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$baseUrl = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($baseUrl === '.' || $baseUrl === '/') $baseUrl = '';

// Dahulukan parameter page agar URL panjang tetap berfungsi meskipun nama folder mengandung spasi.
if (isset($_GET['page']) && is_string($_GET['page']) && $_GET['page'] !== '') {
    $route = trim($_GET['page'], '/');
} else {
    $pathInfo = (string)($_SERVER['PATH_INFO'] ?? '');
    if ($pathInfo !== '') {
        $route = trim(rawurldecode($pathInfo), '/');
    } else {
        $requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $decodedBase = rawurldecode($baseUrl);
        if ($decodedBase !== '' && str_starts_with($requestPath, $decodedBase)) {
            $requestPath = substr($requestPath, strlen($decodedBase));
        }
        $route = trim($requestPath, '/');
        if ($route === '' || $route === 'index.php') $route = 'dashboard';
        elseif (str_starts_with($route, 'index.php/')) $route = trim(substr($route, strlen('index.php/')), '/');
    }
}

$routes = [
    'dashboard' => ['file' => __DIR__ . '/views/dashboard.php', 'title' => 'Dashboard Praktikum 10'],
    'dashboard/index' => ['file' => __DIR__ . '/module/dashboard/index.php', 'title' => 'Dashboard Pengguna'],
    'user/list' => ['file' => __DIR__ . '/modules/user/list.php', 'title' => 'Data Barang'],
    'user/add' => ['file' => __DIR__ . '/modules/user/add.php', 'title' => 'Tambah Barang'],
    'user/edit' => ['file' => __DIR__ . '/modules/user/edit.php', 'title' => 'Ubah Barang'],
    'user/delete' => ['file' => __DIR__ . '/modules/user/delete.php', 'title' => 'Hapus Barang'],
    'artikel/index' => ['file' => __DIR__ . '/module/artikel/index.php', 'title' => 'Daftar Artikel'],
    'artikel/tambah' => ['file' => __DIR__ . '/module/artikel/tambah.php', 'title' => 'Tambah Artikel'],
    'artikel/ubah' => ['file' => __DIR__ . '/module/artikel/ubah.php', 'title' => 'Ubah Artikel'],
    'artikel/hapus' => ['file' => __DIR__ . '/module/artikel/hapus.php', 'title' => 'Hapus Artikel'],
    'kategori/index' => ['file' => __DIR__ . '/module/kategori/index.php', 'title' => 'Daftar Kategori'],
    'kategori/tambah' => ['file' => __DIR__ . '/module/kategori/tambah.php', 'title' => 'Tambah Kategori'],
    'kategori/ubah' => ['file' => __DIR__ . '/module/kategori/ubah.php', 'title' => 'Ubah Kategori'],
    'kategori/hapus' => ['file' => __DIR__ . '/module/kategori/hapus.php', 'title' => 'Hapus Kategori'],
    'auth/register' => ['file' => __DIR__ . '/module/auth/register.php', 'title' => 'Registrasi'],
    'auth/login' => ['file' => __DIR__ . '/module/auth/login.php', 'title' => 'Login'],
    'auth/logout' => ['file' => __DIR__ . '/module/auth/logout.php', 'title' => 'Logout'],
    'profile/index' => ['file' => __DIR__ . '/module/profile/index.php', 'title' => 'Profil Pengguna'],
    'admin/kelola' => ['file' => __DIR__ . '/module/admin/kelola.php', 'title' => 'Pengelolaan Admin'],
];

// Semua perubahan data dan halaman privat wajib diperiksa di sisi server.
$protectedRoutes = [
    'dashboard/index', 'profile/index', 'admin/kelola',
    'user/add', 'user/edit', 'user/delete',
    'artikel/tambah', 'artikel/ubah', 'artikel/hapus',
    'kategori/tambah', 'kategori/ubah', 'kategori/hapus',
];
if (in_array($route, $protectedRoutes, true)) Auth::requireLogin();
if ($route === 'admin/kelola') Auth::requireRole('admin');

$pageTitle = $routes[$route]['title'] ?? '404 - Halaman tidak ditemukan';
require __DIR__ . '/template/header.php';
if (isset($routes[$route])) require $routes[$route]['file'];
else { http_response_code(404); require __DIR__ . '/views/404.php'; }
require __DIR__ . '/template/footer.php';
