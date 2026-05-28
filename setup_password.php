<?php
// setup_password.php — WAJIB DIHAPUS SETELAH DIJALANKAN!
require_once 'config/database.php';
$new_password = 'CafeLumiere1';
$hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 10]);
$sql  = "UPDATE admin SET password='$hash' WHERE username='admin'";
if (db_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
    echo "<div style='font-family:Arial,sans-serif;padding:32px;background:#edfbf0;border:2px solid #5cb85c;border-radius:12px;max-width:480px;margin:48px auto;'>";
    echo "<h2 style='color:#2d6a31;margin-bottom:12px;'>✅ Password Berhasil Diset!</h2>";
    echo "<table style='font-size:.95rem;'>";
    echo "<tr><td style='color:#666;padding:4px 0;'>Username</td><td style='padding:4px 16px;'><strong>admin</strong></td></tr>";
    echo "<tr><td style='color:#666;padding:4px 0;'>Password</td><td style='padding:4px 16px;'><strong>$new_password</strong></td></tr>";
    echo "</table>";
    echo "<p style='color:#c0392b;margin-top:20px;font-size:.9rem;'>⚠️ <strong>HAPUS file ini sekarang!</strong> Jangan biarkan file ini aktif.</p>";
    echo "<div style='margin-top:16px;display:flex;gap:12px;'>";
    echo "<a href='admin/login.php' style='background:#1A1208;color:#C9A84C;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:700;'>→ Login Admin</a>";
    echo "</div></div>";
} else {
    echo "<p style='color:red;font-family:Arial;padding:20px;'>Gagal: " . mysqli_error($conn) . " — Pastikan database sudah diimport.</p>";
}
