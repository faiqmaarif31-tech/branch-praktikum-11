<?php
declare(strict_types=1);

/** Pemeriksaan autentikasi dan otorisasi. Session dimulai oleh front controller. */
class Auth
{
    public static function check(): bool { return isset($_SESSION['user']) && is_array($_SESSION['user']); }
    public static function user(): ?array { return self::check() ? $_SESSION['user'] : null; }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            $base = $GLOBALS['baseUrl'] ?? '';
            header('Location: ' . $base . '/auth/login');
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if ((self::user()['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('<h2>403 - Anda tidak memiliki hak akses.</h2>');
        }
    }
}
