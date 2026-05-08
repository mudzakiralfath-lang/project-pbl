<?php
// insert_user.php
// File ini diletakkan di C:\xampp\htdocs\e-akreditasi-app\

// Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'e-akreditasi';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "<h2>Setup User untuk E-Akreditasi</h2>";

// Hapus user lama (jika ada)
$conn->query("DELETE FROM users WHERE username IN ('admin', 'john_doe', 'jane_smith')");
echo "✓ User lama dihapus<br><br>";

// Buat hash untuk password "password123"
$password_plain = "password123";
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

echo "Password yang digunakan: <strong>password123</strong><br>";
echo "Hash: " . $hashed_password . "<br><br>";

// Insert user admin
$sql_admin = "INSERT INTO users (username, full_name, email, password, role) VALUES 
('admin', 'Administrator', 'admin@akreditasia.com', '$hashed_password', 'admin')";

if ($conn->query($sql_admin)) {
    echo "✅ User <strong>admin</strong> berhasil ditambahkan<br>";
} else {
    echo "❌ Error admin: " . $conn->error . "<br>";
}

// Insert user john_doe
$hash2 = password_hash("password123", PASSWORD_DEFAULT);
$sql_john = "INSERT INTO users (username, full_name, email, password, role) VALUES 
('john_doe', 'John Doe', 'john@example.com', '$hash2', 'user')";

if ($conn->query($sql_john)) {
    echo "✅ User <strong>john_doe</strong> berhasil ditambahkan<br>";
} else {
    echo "❌ Error john_doe: " . $conn->error . "<br>";
}

// Insert user jane_smith
$hash3 = password_hash("password123", PASSWORD_DEFAULT);
$sql_jane = "INSERT INTO users (username, full_name, email, password, role) VALUES 
('jane_smith', 'Jane Smith', 'jane@example.com', '$hash3', 'user')";

if ($conn->query($sql_jane)) {
    echo "✅ User <strong>jane_smith</strong> berhasil ditambahkan<br>";
} else {
    echo "❌ Error jane_smith: " . $conn->error . "<br>";
}

echo "<hr>";
echo "<h3>Login Information:</h3>";
echo "<ul>";
echo "<li><strong>Username:</strong> admin | <strong>Password:</strong> password123</li>";
echo "<li><strong>Username:</strong> john_doe | <strong>Password:</strong> password123</li>";
echo "<li><strong>Username:</strong> jane_smith | <strong>Password:</strong> password123</li>";
echo "</ul>";

echo "<br><a href='login.php'>👉 Klik disini untuk login</a>";

$conn->close();
?>