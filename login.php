<?php
// login.php
session_start();
require_once 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username/email dan password harus diisi!';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: views/dashboard.php");
                exit;
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username/email tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - E-Akreditasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:linear-gradient(135deg,#1e3a5f,#3b82f6); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
        .login-box { background:white; max-width:450px; width:100%; padding:40px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.2); }
        .logo { text-align:center; margin-bottom:20px; }
        .logo i { font-size:50px; color:#2563eb; }
        h2 { text-align:center; color:#1e3a5f; margin-bottom:20px; }
        .error { background:#fee2e2; color:#991b1b; padding:12px; border-radius:12px; margin-bottom:20px; }
        input { width:100%; padding:12px; margin:8px 0 16px; border:1px solid #cbd5e1; border-radius:12px; }
        button { width:100%; padding:12px; background:linear-gradient(95deg,#2563eb,#1e40af); color:white; border:none; border-radius:12px; font-weight:bold; cursor:pointer; }
        .register-link { text-align:center; margin-top:20px; }
        a { color:#2563eb; text-decoration:none; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="logo"><i class="fas fa-chart-line"></i></div>
    <h2>Login E-Akreditasi</h2>
    <?php if ($error): ?><div class="error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username atau Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <div class="register-link">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
</div>
</body>
</html>