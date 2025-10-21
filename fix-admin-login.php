<?php
require_once 'config/database.php';

echo "<h1>Fix Admin Login</h1>";

try {
    // Check if admin exists
    $stmt = $pdo->query("SELECT id, name, email, password FROM users WHERE email = 'admin@esportify.com'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<h2>Admin User Found</h2>";
        echo "<p>ID: " . $admin['id'] . "</p>";
        echo "<p>Name: " . htmlspecialchars($admin['name']) . "</p>";
        echo "<p>Email: " . htmlspecialchars($admin['email']) . "</p>";
        
        // Test current password
        $testPassword = 'admin123';
        if (password_verify($testPassword, $admin['password'])) {
            echo "<p>✅ Current password is working correctly</p>";
        } else {
            echo "<p>❌ Current password is not working</p>";
            
            // Update password
            $newPassword = password_hash($testPassword, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            
            if ($updateStmt->execute([$newPassword, $admin['id']])) {
                echo "<p>✅ Password updated successfully</p>";
            } else {
                echo "<p>❌ Failed to update password</p>";
            }
        }
    } else {
        echo "<h2>Creating New Admin User</h2>";
        
        // Create admin user
        $name = 'Admin User';
        $email = 'admin@esportify.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, status, email_verified, created_at) 
            VALUES (?, ?, ?, 'admin', 'active', 1, NOW())
        ");
        
        if ($stmt->execute([$name, $email, $password])) {
            $adminId = $pdo->lastInsertId();
            echo "<p>✅ Admin user created successfully!</p>";
            echo "<p>ID: " . $adminId . "</p>";
        } else {
            echo "<p>❌ Failed to create admin user</p>";
        }
    }
    
    // Verify admin user
    echo "<h2>Verification</h2>";
    $stmt = $pdo->query("SELECT id, name, email, role, status FROM users WHERE email = 'admin@esportify.com'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>✅ Admin user verified:</p>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
        
        // Test login
        echo "<h2>Test Login</h2>";
        $testPassword = 'admin123';
        $stmt = $pdo->query("SELECT password FROM users WHERE email = 'admin@esportify.com'");
        $result = $stmt->fetch();
        
        if (password_verify($testPassword, $result['password'])) {
            echo "<p>✅ Login test successful!</p>";
            echo "<p><strong>Credentials:</strong></p>";
            echo "<p>Email: admin@esportify.com</p>";
            echo "<p>Password: admin123</p>";
        } else {
            echo "<p>❌ Login test failed</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p><a href='debug-admin-login.php'>Debug Admin Login</a></p>";
echo "<p><a href='login.php'>Try Login</a></p>";
echo "<p><a href='admin/dashboard.php'>Admin Dashboard</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Admin Login - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
