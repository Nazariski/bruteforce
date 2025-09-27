<?php
session_start();

// Data user yang sama
$users = [
    'admin' => 'yoqr',
    'user' => 'password',
    'test' => 'password'
];

function bruteForceAttack($username, $maxLength = 4) {
    global $users;
    
    $characters = 'abcdefghijklmnopqrstuvwxyz';
    $startTime = microtime(true);
    $attempts = 0;
    $foundPassword = null;
    
    echo "<h2>🔓 Brute Force Attack pada user: <strong>$username</strong></h2>";
    echo "<p>Mencoba kombinasi hingga $maxLength karakter...</p>";
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
    
    // Generate semua kombinasi
    for ($length = 1; $length <= $maxLength; $length++) {
        echo "<p>🎯 Mencoba password panjang $length karakter...</p>";
        
        $combinations = pow(strlen($characters), $length);
        echo "<p>Kombinasi yang mungkin: " . number_format($combinations) . "</p>";
        
        // Generate passwords
        generatePasswords('', $length, $characters, $username, $attempts, $foundPassword, $users);
        
        if ($foundPassword) {
            break;
        }
    }
    
    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;
    
    echo "</div>";
    
    if ($foundPassword) {
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
        echo "<h3>✅ PASSWORD DITEMUKAN!</h3>";
        echo "<p><strong>Password:</strong> $foundPassword</p>";
        echo "<p><strong>Total Attempts:</strong> " . number_format($attempts) . "</p>";
        echo "<p><strong>Waktu:</strong> " . number_format($executionTime, 2) . " detik</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
        echo "<h3>❌ Password tidak ditemukan</h3>";
        echo "<p><strong>Total Attempts:</strong> " . number_format($attempts) . "</p>";
        echo "<p><strong>Waktu:</strong> " . number_format($executionTime, 2) . " detik</p>";
        echo "</div>";
    }
}

function generatePasswords($current, $length, $chars, $username, &$attempts, &$foundPassword, $users) {
    if (strlen($current) == $length) {
        $attempts++;
        
        // Tampilkan progress setiap 5000 attempt
        if ($attempts % 5000 == 0) {
            echo "Attempt #" . number_format($attempts) . ": Mencoba '$current'<br>";
            flush();
            ob_flush();
        }
        
        // Check password
        if (isset($users[$username]) && $users[$username] === $current) {
            $foundPassword = $current;
            return true;
        }
        return false;
    }
    
    for ($i = 0; $i < strlen($chars); $i++) {
        if (generatePasswords($current . $chars[$i], $length, $chars, $username, $attempts, $foundPassword, $users)) {
            return true;
        }
        
        // Stop jika sudah ditemukan
        if ($foundPassword) return true;
    }
    
    return false;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brute Force Attack Demo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { padding: 8px; width: 200px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #c82333; }
        .info { background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .attempt { font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔓 Brute Force Attack Simulator</h1>
        
        <div class="info">
            <h3>📝 Informasi:</h3>
            <p><strong>Username target:</strong> admin, user, test</p>
            <p><strong>Password sebenarnya:</strong> "password"</p>
            <p><strong>Warning:</strong> Brute force dengan panjang > 4 karakter akan memakan waktu lama!</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="username">Username Target:</label>
                <select id="username" name="username" required>
                    <option value="admin">admin</option>
                    <option value="user">user</option>
                    <option value="test">test</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="max_length">Panjang Maksimal Password:</label>
                <select id="max_length" name="max_length" required>
                    <option value="3">3 karakter (cepat)</option>
                    <option value="4" selected>4 karakter (sedang)</option>
                    <option value="5">5 karakter (lambat)</option>
                    <option value="6">6 karakter (sangat lambat)</option>
                </select>
            </div>
            
            <button type="submit" name="attack">🚀 Jalankan Brute Force</button>
        </form>

        <?php
        if (isset($_POST['attack'])) {
            $username = $_POST['username'];
            $maxLength = intval($_POST['max_length']);
            
            echo "<hr>";
            bruteForceAttack($username, $maxLength);
        }
        ?>

        <div style="margin-top: 30px;">
            <a href="login.html" style="background: #6c757d; color: white; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block;">
                ← Kembali ke Login
            </a>
            <a href="dictionary_attack.php" style="background: #ffc107; color: black; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-left: 10px;">
                📚 Coba Dictionary Attack
            </a>
        </div>
    </div>
</body>
</html>