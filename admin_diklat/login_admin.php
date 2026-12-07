<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard_admin.php");
    exit;
}

// Pastikan akun admin default menggunakan hash Bcrypt asli dari "adminabcd"
$cek_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = 'admin@diklat.go.id' LIMIT 1");
if ($cek_admin && mysqli_num_rows($cek_admin) === 0) {
    $default_hash = password_hash("adminabcd", PASSWORD_DEFAULT);
    mysqli_query($koneksi, "INSERT INTO admin (nama_admin, username, password) VALUES ('Panitia Diklat', 'admin@diklat.go.id', '$default_hash')");
} elseif ($cek_admin && mysqli_num_rows($cek_admin) === 1) {
    $row_def = mysqli_fetch_assoc($cek_admin);
    // Jika password belum cocok dengan "adminabcd" (misal masih teks biasa atau hash contoh), perbarui ke hash asli
    if (!password_verify("adminabcd", $row_def['password']) && ($row_def['password'] === 'adminabcd' || strpos($row_def['password'], '$2y$10$92IXUNpkj') === 0)) {
        $new_hash = password_hash("adminabcd", PASSWORD_DEFAULT);
        $id_def   = (int)$row_def['id_admin'];
        mysqli_query($koneksi, "UPDATE admin SET password = '$new_hash' WHERE id_admin = $id_def");
    }
}

$error_login = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    $query  = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        // Verifikasi murni menggunakan password_verify()
        if (password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['id_admin']        = $admin['id_admin'];
            $_SESSION['nama_admin']      = $admin['nama_admin'];
            $_SESSION['username']        = $admin['username'];

            header("Location: dashboard_admin.php");
            exit;
        } else {
            $error_login = "Password yang Anda masukkan salah.";
        }
    } else {
        $error_login = "Username atau email tidak terdaftar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SI-DIKLAT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="card-login">
            <div class="text-center mb-4">
                <div class="login-icon-box">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h1 class="fw-bold mb-1" style="font-size: 1.25rem; color: #0F172A;">Login Administrator</h1>
                <p class="mb-0" style="font-size: 0.875rem; color: #64748B;">Sistem Pendaftaran Pelatihan Diklat</p>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'logout'): ?>
                <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 0.8125rem; border-radius: 8px;">
                    <i class="fa-solid fa-circle-info me-1"></i> Anda telah keluar dari sesi Administrator.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'belum_login'): ?>
                <div class="alert alert-warning py-2 px-3 mb-3" style="font-size: 0.8125rem; border-radius: 8px;">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Silakan login terlebih dahulu untuk mengakses panel admin.
                </div>
            <?php endif; ?>

            <?php if (!empty($error_login)): ?>
                <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 0.8125rem; border-radius: 8px;">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $error_login; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="d-block fw-medium mb-1" style="font-size: 0.875rem; color: #334155;">Username / Email</label>
                    <div class="input-icon-group">
                        <span class="input-icon-left">
                            <i class="fa-solid fa-user" style="font-size: 0.875rem;"></i>
                        </span>
                        <input type="text" name="username" value="admin@diklat.go.id" required class="form-control input-with-icon-left">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="d-block fw-medium mb-1" style="font-size: 0.875rem; color: #334155;">Password</label>
                    <div class="input-icon-group">
                        <span class="input-icon-left">
                            <i class="fa-solid fa-lock" style="font-size: 0.875rem;"></i>
                        </span>
                        <input type="password" id="login-pass" name="password" value="adminabcd" required class="form-control input-with-icon-both">
                        <button type="button" onclick="togglePassword()" class="btn-toggle-pass" title="Intip Password">
                            <i id="eye-icon" class="fa-solid fa-eye" style="font-size: 0.875rem;"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-login-submit">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-4 pt-3 text-center" style="border-top: 1px solid #F1F5F9;">
                <a href="../index.php" class="text-decoration-none fw-medium" style="font-size: 0.875rem; color: #64748B;">
                    ← Kembali ke Beranda Peserta
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passInput = document.getElementById('login-pass');
            const eyeIcon = document.getElementById('eye-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>