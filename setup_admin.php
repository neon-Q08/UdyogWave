<?php
require_once 'config/config.php';

echo "<h2>Admin User Setup</h2>";

// Check if admin user exists
$admin = fetchSingle("SELECT * FROM users WHERE email = 'admin@udyogwave.com'");

if ($admin) {
    echo "<p style='color: green;'>✅ Admin user already exists!</p>";
    echo "<p><strong>Email:</strong> " . $admin['email'] . "</p>";
    echo "<p><strong>Name:</strong> " . $admin['name'] . "</p>";
    echo "<p><strong>Role:</strong> " . $admin['role'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ Admin user not found. Creating...</p>";
    
    // Create admin user
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = executeQuery(
        "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)",
        ['Admin', 'admin@udyogwave.com', $hashedPassword, 'admin'],
        'ssss'
    );
    
    if ($stmt) {
        echo "<p style='color: green;'>✅ Admin user created successfully!</p>";
        echo "<p><strong>Email:</strong> admin@udyogwave.com</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create admin user.</p>";
    }
}

// Test login
echo "<hr><h3>Testing Login</h3>";
$testEmail = 'admin@udyogwave.com';
$testPassword = 'admin123';

$user = fetchSingle("SELECT * FROM users WHERE email = ?", [$testEmail], 's');

if ($user && password_verify($testPassword, $user['password_hash'])) {
    echo "<p style='color: green;'>✅ Login test successful!</p>";
    echo "<p>You can now login with:</p>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@udyogwave.com</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ Login test failed.</p>";
    if ($user) {
        echo "<p>User exists but password verification failed.</p>";
    } else {
        echo "<p>User not found.</p>";
    }
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3 {
    color: #333;
}
p {
    margin: 10px 0;
}
ul {
    background: white;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #007cba;
}
</style>
