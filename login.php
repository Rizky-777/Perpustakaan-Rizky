<?php
/**
 * File        : login.php
 * Deskripsi   : Halaman login petugas perpustakaan
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/koneksi.php';

// Memanggil fungsi untuk memulai session
startSession();

// Mengecek apakah variabel session 'user_id' sudah terisi (artinya user sudah login)
if (!empty($_SESSION['user_id'])) {
    // Jika sudah login, langsung arahkan (redirect) ke halaman dashboard
    header('Location: ' . BASE_URL . '/pages/dashboard/index.php');
    // Hentikan eksekusi script di bawahnya
    exit;
}

$error = '';

// Proses hanya dijalankan jika form di-submit dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap input username dari form, trim() digunakan untuk menghapus spasi berlebih
    $username = trim($_POST['username'] ?? '');
    // Menangkap input password dari form
    $password = $_POST['password'] ?? '';

    // Validasi server-side: pastikan username dan password tidak dikosongkan
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Mencegah SQL Injection dengan menggunakan Prepared Statement PDO
        // Query mencari baris data user yang username-nya cocok
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        // Menjalankan eksekusi query dengan mengirimkan nilai username
        $stmt->execute([':username' => $username]);
        // Mengambil (fetch) hasil query dalam bentuk array asosiatif
        $user = $stmt->fetch();

        // Mengecek apakah user ditemukan di DB DAN mencocokkan hash password-nya
        // fungsi password_verify() otomatis mengecek input password dengan hash di database
        if ($user && password_verify($password, $user['password'])) {
            // Jika login berhasil — simpan data user ke dalam Session
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_nama']     = $user['nama'];
            $_SESSION['user_username'] = $user['username'];

            // Regenerate session ID untuk keamanan dari serangan Session Fixation
            session_regenerate_id(true);

            // Arahkan user masuk ke halaman dashboard
            header('Location: ' . BASE_URL . '/pages/dashboard/index.php');
            exit; // Hentikan eksekusi script setelah redirect
        } else {
            // Jika password salah atau user tidak ditemukan
            $error = 'Username atau password salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Informasi Perpustakaan Daerah Cakrawala">
    <title>Login — Perpustakaan Cakrawala</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body class="login-page">

<div class="login-card card" role="main">
    <div class="login-header">
        <i class="bi bi-book-half fs-1 d-block mb-2"></i>
        <h1 class="h4 fw-bold mb-0">Perpustakaan Daerah</h1>
        <p class="mb-0 opacity-75 small">"Cakrawala"</p>
    </div>

    <div class="login-body">
        <h2 class="h5 fw-semibold mb-1 text-center">Masuk ke Sistem</h2>
        <p class="text-muted text-center small mb-4">Silakan login dengan akun petugas</p>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert" id="alertError">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="" novalidate id="formLogin">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        required
                        autocomplete="username"
                        maxlength="50"
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                        maxlength="100"
                    >
                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" title="Tampilkan/sembunyikan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2" id="btnLogin">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>

        <hr class="my-3">
        <p class="text-center text-muted small mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Demo: <strong>admin</strong> / <strong>admin123</strong>
        </p>
    </div>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function () {
    const pwd  = document.getElementById('password');
    const icon = this.querySelector('i');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        pwd.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>
</body>
</html>
