<?php
require_once __DIR__ . '/includes/auth.php';

// Kosongkan seluruh data array session
$_SESSION = [];

// Hapus cookie session di browser jika ada
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Hancurkan session di server lalu arahkan kembali ke halaman login
session_destroy();
header('Location: login.php');
exit;