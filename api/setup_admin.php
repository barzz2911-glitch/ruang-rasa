<?php

require_once __DIR__ . '/config.php';
$db = getDB();

$email    = 'Admin@ruangrasa.com';
$password = 'ruangrasa';
$nama     = 'Administrator';
$hashed   = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah admin dengan email ini sudah ada
$stmt = $db->prepare("SELECT id FROM admins WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    // Update password jika sudah ada
    $upd = $db->prepare("UPDATE admins SET password = ?, nama = ? WHERE email = ?");
    $upd->bind_param('sss', $hashed, $nama, $email);
    $ok = $upd->execute();
    $msg = $ok ? "✅ Password admin berhasil diperbarui!" : "❌ Gagal update: " . $db->error;
} else {
    // Insert admin baru
    $ins = $db->prepare("INSERT INTO admins (nama, email, password) VALUES (?, ?, ?)");
    $ins->bind_param('sss', $nama, $email, $hashed);
    $ok = $ins->execute();
    $msg = $ok ? "✅ Akun admin berhasil dibuat!" : "❌ Gagal insert: " . $db->error;
}

$db->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Setup Admin – Ruang Rasa</title>
  <style>
    body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #1a0010; margin: 0; }
    .box { background: #fff; border-radius: 16px; padding: 40px; max-width: 420px; width: 100%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
    h2 { color: #880e4f; margin-bottom: 20px; }
    .msg { font-size: 1.1rem; margin-bottom: 20px; color: #333; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; text-align: left; }
    td { padding: 8px 12px; border-bottom: 1px solid #f0e0e8; font-size: 0.88rem; }
    td:first-child { font-weight: 700; color: #880e4f; width: 40%; }
    .warn { background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #856404; }
    a { display: inline-block; margin-top: 16px; color: #c2185b; font-size: 0.85rem; }
  </style>
</head>
<body>
<div class="box">
  <h2>⚙️ Setup Admin – Ruang Rasa</h2>
  <p class="msg"><?= $msg ?></p>
  <table>
    <tr><td>Email</td><td><?= htmlspecialchars($email) ?></td></tr>
    <tr><td>Password</td><td><?= htmlspecialchars($password) ?></td></tr>
    <tr><td>Nama</td><td><?= htmlspecialchars($nama) ?></td></tr>
  </table>
  <div class="warn">
    ⚠️ <strong>Penting:</strong> Setelah berhasil login, segera <strong>hapus file ini</strong>
    (<code>api/setup_admin.php</code>) dari server untuk keamanan!
  </div>
  <a href="../admin/login.html">→ Pergi ke halaman login admin</a>
</div>
</body>
</html>