<?php
// register.php
require_once 'koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $agree = isset($_POST['agree']);

    if (empty($nama) || empty($email) || empty($telepon) || empty($status) || empty($password)) {
        $error = 'Semua kolom harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email tidak valid!';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter!';
    } elseif ($password !== $confirm) {
        $error = 'Password dan konfirmasi tidak cocok!';
    } elseif (!$agree) {
        $error = 'Harus menyetujui syarat & ketentuan!';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            $username = strtolower(preg_replace('/[^a-z0-9]/i', '', explode('@', $email)[0]));
            $base = $username;
            $i = 1;
            while (true) {
                $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $cek->bind_param("s", $username);
                $cek->execute();
                if ($cek->get_result()->num_rows === 0) break;
                $username = $base . $i;
                $i++;
            }
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $stmt = $conn->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $nama, $email, $hashed, $role);
            if ($stmt->execute()) {
                $success = 'Pendaftaran berhasil! Silakan login.';
                header("refresh:2;url=login.php");
            } else {
                $error = 'Gagal mendaftar: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - E-Akreditasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#eef2ff; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
        .register-box { background:white; max-width:500px; width:100%; padding:40px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h2 { color:#1e3a5f; margin-bottom:10px; }
        .error { background:#fee2e2; color:#991b1b; padding:12px; border-radius:12px; margin-bottom:20px; }
        .success { background:#dcfce7; color:#166534; padding:12px; border-radius:12px; margin-bottom:20px; }
        input, select { width:100%; padding:12px; margin:8px 0 16px; border:1px solid #cbd5e1; border-radius:12px; }
        button { width:100%; padding:12px; background:linear-gradient(95deg,#2563eb,#1e40af); color:white; border:none; border-radius:12px; font-weight:bold; cursor:pointer; }
        .checkbox-group { display:flex; align-items:center; gap:10px; margin:15px 0; }
        .login-link { text-align:center; margin-top:20px; }
        a { color:#2563eb; text-decoration:none; }
    </style>
</head>
<body>
<div class="register-box">
    <h2>Daftar Akun Baru</h2>
    <?php if ($error): ?><div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="telepon" placeholder="Nomor Telepon" required>
        <select name="status" required>
            <option value="">Pilih Status</option>
            <option value="dosen">Dosen</option>
            <option value="user">Staf</option>
        </select>
        <input type="password" name="password" placeholder="Password (min 8 karakter)" required>
        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
        <div class="checkbox-group">
            <input type="checkbox" name="agree" required> <label>Saya menyetujui <a href="#">syarat & ketentuan</a></label>
        </div>
        <button type="submit">Daftar</button>
    </form>
    <div class="login-link">Sudah punya akun? <a href="login.php">Login di sini</a></div>
</div>
</body>
</html>