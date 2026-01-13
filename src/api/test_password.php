<?php
/**
 * Test Password Verification Script
 * Open in browser: http://localhost/rekam_medis_api/test_password.php
 */

// Database connection
$conn = new mysqli('localhost', 'root', '', 'rekam_medis');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Password Test & Reset Tool</h2>";

// Test different passwords
$test_passwords = ['password', 'admin123', '123', '12345'];
$username = 'admin';

// Get current user data
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    echo "<h3>Current User Data:</h3>";
    echo "<p>Username: <strong>" . $user['username'] . "</strong></p>";
    echo "<p>Password Hash: <code>" . $user['password'] . "</code></p>";
    
    echo "<h3>Password Verification Test:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Password</th><th>Result</th></tr>";
    
    foreach ($test_passwords as $pwd) {
        $verify = password_verify($pwd, $user['password']);
        $status = $verify ? '<span style="color:green">✓ MATCH</span>' : '<span style="color:red">✗ NO MATCH</span>';
        echo "<tr><td><strong>$pwd</strong></td><td>$status</td></tr>";
    }
    echo "</table>";
    
    // Generate new hashes
    echo "<h3>Reset Password Options:</h3>";
    echo "<p>Click SQL query to copy and run in phpMyAdmin:</p>";
    
    $options = [
        '123' => password_hash('123', PASSWORD_BCRYPT),
        'admin123' => password_hash('admin123', PASSWORD_BCRYPT),
        'password' => password_hash('password', PASSWORD_BCRYPT)
    ];
    
    foreach ($options as $pwd => $hash) {
        echo "<div style='margin:10px 0; padding:10px; background:#f0f0f0;'>";
        echo "<strong>Password: $pwd</strong><br>";
        echo "<code style='background:white;padding:5px;display:block;margin:5px 0;'>UPDATE users SET password = '$hash' WHERE username = 'admin';</code>";
        echo "</div>";
    }
    
} else {
    echo "<p style='color:red'>User 'admin' not found in database!</p>";
}

$conn->close();
?>
