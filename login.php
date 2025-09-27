<?php
session_start();

// Data user sederhana (TANPA HASHING - untuk demo saja)
$users = [
    'admin' => 'yoqr',
    'user' => 'password',
    'test' => 'password'
];

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (isset($users[$username]) && $users[$username] === $password) {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $message = "✅ Login BERHASIL! Selamat datang, $username";
    $class = "success";
} else {
    $message = "❌ Login GAGAL! Username atau password salah";
    $class = "error";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .result { padding: 20px; border-radius: 5px; margin: 20px 0; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .back-link { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Hasil Login</h1>
    
    <div class="result <?php echo $class; ?>">
        <h3><?php echo $message; ?></h3>
        <?php if (isset($_SESSION['loggedin'])): ?>
            <p>Status: Terautentikasi</p>
        <?php endif; ?>
    </div>
    
    <a href="login.html" class="back-link">← Kembali ke Login</a>
    <br>
    <a href="brute_force.php" class="back-link">🔓 Coba Brute Force Attack</a>
</body>
</html>