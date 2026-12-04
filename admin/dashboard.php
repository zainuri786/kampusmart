<?php
require_once __DIR__ . '/../includes/auth.php';

// Proteksi backend: hanya role 'admin' yang boleh mengakses halaman ini
wajib_admin('../login.php', '../index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KampusMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">KampusMart — Panel Admin</span>
        <div>
            <span class="text-white me-3 small">
                Admin: <?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Lihat Beranda</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="alert alert-success">
        <strong>Akses Admin Terverifikasi!</strong> Anda berhasil masuk sebagai <code>admin</code>.
    </div>
    <p class="text-muted">Kerangka dashboard admin siap digunakan untuk integrasi menu pengelolaan produk, kategori, dan pesanan.</p>
</div>
</body>
</html>