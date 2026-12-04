<?php
/**
 * Pusat manajemen session, token CSRF, dan pembatasan hak akses (role).
 * File ini dipanggil di bagian paling atas setiap halaman yang membutuhkan autentikasi.
 */

// Pastikan session hanya dimulai sekali
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Membuat dan mengambil token CSRF unik per session pengguna.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memeriksa kecocokan token CSRF yang dikirim dari form POST.
 */
function verifikasi_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Mengecek apakah pengguna sudah login.
 */
function sudah_login(): bool
{
    return isset($_SESSION['id_user']) && isset($_SESSION['role']);
}

/**
 * Mewajibkan pengguna untuk login sebelum mengakses halaman.
 */
function wajib_login(string $login_path = 'login.php'): void
{
    if (!sudah_login()) {
        header("Location: " . $login_path);
        exit;
    }
}

/**
 * Membatasi halaman agar hanya bisa diakses oleh role 'admin'.
 * Validasi dilakukan langsung di server (backend).
 */
function wajib_admin(string $login_path = '../login.php', string $beranda_path = '../index.php'): void
{
    wajib_login($login_path);

    if ($_SESSION['role'] !== 'admin') {
        header("Location: " . $beranda_path);
        exit;
    }
}

/**
 * Membatasi halaman agar hanya bisa diakses oleh role 'pelanggan'.
 */
function wajib_pelanggan(string $login_path = 'login.php', string $admin_path = 'admin/dashboard.php'): void
{
    wajib_login($login_path);

    if ($_SESSION['role'] !== 'pelanggan') {
        header("Location: " . $admin_path);
        exit;
    }
}