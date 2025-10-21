<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Admin Login Test</h1>";

// Test 1: Check if admin user exists
echo "<h2>Test 1: Check Admin User</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role, status, password FROM users WHERE email = 'admin@esportify.com'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>✅ Admin user found:</p>";
        echo "<ul>";
        echo "<li>ID: " . $admin['id'] . "</li>";
        echo "<li>Name: " . htmlspecialchars($admin['name']) . "</li>";
        echo "<li>Email: " . htmlspecialchars($admin['email']) . "</li>";
        echo "<li>Role: " . $admin['role'] . "</li>";
        echo "<li>Status: " . $admin['status'] . "</li>";
        echo "</ul>";
    } else {
        echo "<p>❌ Admin user not found</p>";
        echo "<p><a href='create-admin-user.php'>Create Admin User</a></p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Test password verification
echo "<h2>Test 2: Password Verification</h2>";
$testPassword = 'admin123';
$storedPassword = $admin['password'];

if (password_verify($testPassword, $storedPassword)) {
    echo "<p>✅ Password verification successful</p>";
} else {
    echo "<p>❌ Password verification failed</p>";
    echo "<p>Let's fix the password...</p>";
    
    // Update password
    $newPassword = password_hash($testPassword, PASSWORD_DEFAULT);
    $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    
    if ($updateStmt->execute([$newPassword, $admin['id']])) {
        echo "<p>✅ Password updated successfully</p>";
        
        // Test again
        if (password_verify($testPassword, $newPassword)) {
            echo "<p>✅ Password verification now successful</p>";
        } else {
            echo "<p>❌ Password verification still failed</p>";
        }
    } else {
        echo "<p>❌ Failed to update password</p>";
    }
}

// Test 3: Simulate login process
echo "<h2>Test 3: Simulate Login Process</h2>";
if ($admin['status'] === 'active') {
    echo "<p>✅ User status is active</p>";
    
    // Set session variables
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['user_name'] = $admin['name'];
    $_SESSION['user_email'] = $admin['email'];
    $_SESSION['user_role'] = $admin['role'];
    
    echo "<p>✅ Session variables set</p>";
    echo "<p>Is logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "</p>";
    echo "<p>Is admin: " . (isAdmin() ? 'YES' : 'NO') . "</p>";
    
    if (isLoggedIn() && isAdmin()) {
        echo "<p>✅ Login simulation successful!</p>";
        echo "<p><a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
        echo "<p><a href='dashboard.php'>Go to User Dashboard</a></p>";
    } else {
        echo "<p>❌ Login simulation failed</p>";
    }
} else {
    echo "<p>❌ User status is not active: " . $admin['status'] . "</p>";
}

// Test 4: Test actual login form
echo "<h2>Test 4: Test Login Form</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p>Testing login with:</p>";
    echo "<p>Email: " . htmlspecialchars($email) . "</p>";
    echo "<p>Password: " . str_repeat('*', strlen($password)) . "</p>";
    
    // Use the same logic as login.php
    if (empty($email) || empty($password)) {
        echo "<p>❌ Empty fields</p>";
    } elseif (!validateEmail($email)) {
        echo "<p>❌ Invalid email format</p>";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            echo "<p>✅ Login successful!</p>";
            echo "<p>User: " . htmlspecialchars($user['name']) . "</p>";
            echo "<p>Role: " . $user['role'] . "</p>";
        } else {
            echo "<p>❌ Login failed</p>";
            if (!$user) {
                echo "<p>User not found or inactive</p>";
            } else {
                echo "<p>Password incorrect</p>";
            }
        }
    }
} else {
    echo "<form method='POST' style='background: #f5f5f5; padding: 20px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>Test Login Form</h3>";
    echo "<p><label>Email: <input type='email' name='email' value='admin@esportify.com' required></label></p>";
    echo "<p><label>Password: <input type='password' name='password' value='admin123' required></label></p>";
    echo "<p><button type='submit'>Test Login</button></p>";
    echo "</form>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
echo "<p><a href='debug-admin-login.php'>Debug Admin Login</a></p>";
echo "<p><a href='fix-admin-login.php'>Fix Admin Login</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Admin Login - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { background: #f5f5f5; padding: 20px; border-radius: 5px; margin: 10px 0; }
        input, button { padding: 8px; margin: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
