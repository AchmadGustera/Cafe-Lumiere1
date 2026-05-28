<?php
session_start();
require_once '../config/database.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if (isset($_SESSION['flash_error'])) { $error = $_SESSION['flash_error']; unset($_SESSION['flash_error']); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = db_escape($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $result = db_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");
        if ($result && mysqli_num_rows($result) > 0) {
            $admin = mysqli_fetch_assoc($result);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_nama'] = $admin['nama_lengkap'];
                $_SESSION['admin_user'] = $admin['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - Cafe Lumiere</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <h2><span>Cafe</span> Lumiere</h2>
            <p>Panel Administrasi</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:0.95rem;">
                Masuk ke Dashboard
            </button>
        </form>

        <div style="text-align:center;margin-top:24px;font-size:0.8rem;color:var(--text-2);">
            <a href="../customer/index.php" style="color:var(--gold);text-decoration:none;">← Kembali ke Halaman Customer</a>
        </div>

        <div style="margin-top:20px;padding:14px;background:var(--bg);border-radius:8px;font-size:0.78rem;color:var(--text-2);">
            <strong>Default Login:</strong><br>
            Username: <code>admin</code> | Password: <code>password</code><br>
            <span style="color:#c0392b;">Segera ganti password setelah login pertama!</span>
        </div>
    </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
