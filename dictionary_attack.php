<?php
session_start();

$users = [
    'admin' => 'yoqr',
    'user' => 'password',
    'test' => 'test'
];

// Common passwords wordlist
$commonPasswords = [
    '123', '1234', '12345', '123456', 'admin', 'password', 'pass', 'test',
    'hello', 'qwerty', 'letmein', 'welcome', 'abc123', 'password1',
    '12345678', '123456789', 'admin123', 'user', 'test123'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dictionary Attack Demo</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        button { background: #ffc107; color: black; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #e0a800; }
        .attempt { font-family: monospace; background: #f8f9fa; padding: 2px 5px; margin: 2px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Dictionary Attack Demo</h1>
        
        <form method="POST">
            <label for="username">Username Target:</label>
            <select id="username" name="username" required>
                <option value="admin">admin</option>
                <option value="user">user</option>
                <option value="test">test</option>
            </select>
            
            <button type="submit" name="attack">🚀 Jalankan Dictionary Attack</button>
        </form>

        <?php
        if (isset($_POST['attack'])) {
            $username = $_POST['username'];
            $startTime = microtime(true);
            $attempts = 0;
            $found = false;
            
            echo "<h2>🔓 Dictionary Attack pada user: <strong>$username</strong></h2>";
            echo "<p>Menggunakan " . count($commonPasswords) . " kata umum...</p>";
            echo "<div style='max-height: 300px; overflow-y: auto; background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
            
            foreach ($commonPasswords as $password) {
                $attempts++;
                $status = "❌";
                
                if (isset($users[$username]) && $users[$username] === $password) {
                    $status = "✅";
                    $found = true;
                }
                
                echo "<div class='attempt'>Attempt #$attempts: $password $status</div>";
                
                if ($found) break;
                
                // Delay kecil untuk simulasi
                usleep(100000); // 0.1 second
            }
            
            echo "</div>";
            
            $endTime = microtime(true);
            $executionTime = $endTime - $startTime;
            
            if ($found) {
                echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                echo "<h3>✅ PASSWORD DITEMUKAN!</h3>";
                echo "<p><strong>Password:</strong> $password</p>";
                echo "<p><strong>Total Attempts:</strong> $attempts</p>";
                echo "<p><strong>Waktu:</strong> " . number_format($executionTime, 2) . " detik</p>";
                echo "</div>";
            } else {
                echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                echo "<h3>❌ Password tidak ditemukan dalam wordlist</h3>";
                echo "<p><strong>Total Attempts:</strong> $attempts</p>";
                echo "<p><strong>Waktu:</strong> " . number_format($executionTime, 2) . " detik</p>";
                echo "</div>";
            }
        }
        ?>
        
        <div style="margin-top: 30px;">
            <a href="login.html" style="background: #6c757d; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
                ← Kembali ke Login
            </a>
        </div>
    </div>
</body>
</html>