<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// Jika sudah login, langsung arahkan ke halaman masing-masing role
if (sudah_login()) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

$error = '';
$email = '';
$flash_sukses = $_SESSION['flash_sukses'] ?? '';
unset($_SESSION['flash_sukses']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifikasi_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Email dan password wajib diisi.';
        } else {
            // Cari pengguna berdasarkan email
            $stmt = $pdo->prepare("SELECT id_user, nama, email, password, role FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Verifikasi kecocokan password dengan hash di database
            if ($user && password_verify($password, $user['password'])) {
                // Regenerasi ID session untuk mencegah serangan session fixation
                session_regenerate_id(true);

                // Simpan identitas penting ke dalam session
                $_SESSION['id_user'] = (int) $user['id_user'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];

                // Arahkan halaman sesuai role pengguna
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                // Pesan error dibuat umum agar tidak membocorkan apakah email terdaftar atau tidak
                $error = 'Email atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KampusMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-1 text-center">Login KampusMart</h4>
                    <p class="text-muted text-center small mb-4">Masuk sebagai Pelanggan atau Admin</p>

                    <?php if ($flash_sukses !== ''): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($flash_sukses, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center mb-1 small">
                        Belum punya akun? <a href="register.php">Daftar Pelanggan</a>
                    </p>
                    <p class="text-center mb-0 small">
                        <a href="index.php" class="text-muted">Kembali ke Beranda</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>