<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Admin Login Debug</h1>";

// Check database connection
echo "<h2>1. Database Connection</h2>";
try {
    $stmt = $pdo->query("SELECT 1");
    echo "<p>✅ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// Check if admin user exists
echo "<h2>2. Admin User Check</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role, status, email_verified FROM users WHERE email = 'admin@esportify.com'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>✅ Admin user found:</p>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    } else {
        echo "<p>❌ No admin user found with email: admin@esportify.com</p>";
        
        // Check all users
        echo "<h3>All Users in Database:</h3>";
        $stmt = $pdo->query("SELECT id, name, email, role, status FROM users ORDER BY id");
        $users = $stmt->fetchAll();
        
        if ($users) {
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . $user['id'] . "</td>";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . $user['role'] . "</td>";
                echo "<td>" . $user['status'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No users found in database</p>";
        }
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking admin user: " . $e->getMessage() . "</p>";
}

// Test password verification
echo "<h2>3. Password Verification Test</h2>";
if ($admin) {
    $testPassword = 'admin123';
    $storedHash = $admin['password'] ?? '';
    
    echo "<p>Testing password: admin123</p>";
    echo "<p>Stored hash: " . substr($storedHash, 0, 20) . "...</p>";
    
    if (password_verify($testPassword, $storedHash)) {
        echo "<p>✅ Password verification successful</p>";
    } else {
        echo "<p>❌ Password verification failed</p>";
        
        // Try to create a new hash
        $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
        echo "<p>New hash would be: " . substr($newHash, 0, 20) . "...</p>";
    }
}

// Check session status
echo "<h2>4. Current Session Status</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Is logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "</p>";
echo "<p>Is admin: " . (isAdmin() ? 'YES' : 'NO') . "</p>";

if (!empty($_SESSION)) {
    echo "<p>Session data:</p>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>No session data</p>";
}

// Test login form
echo "<h2>5. Test Login Form</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<p>Attempting login with:</p>";
    echo "<p>Email: " . htmlspecialchars($email) . "</p>";
    echo "<p>Password: " . str_repeat('*', strlen($password)) . "</p>";
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>✅ User found in database</p>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
        
        if (password_verify($password, $user['password'])) {
            echo "<p>✅ Password is correct</p>";
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            echo "<p>✅ Session variables set</p>";
            echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
            echo "<p><a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
        } else {
            echo "<p>❌ Password is incorrect</p>";
        }
    } else {
        echo "<p>❌ User not found or inactive</p>";
    }
} else {
    echo "<form method='POST' style='background: #f5f5f5; padding: 20px; border-radius: 5px;'>";
    echo "<h3>Test Login</h3>";
    echo "<p><label>Email: <input type='email' name='email' value='admin@esportify.com' required></label></p>";
    echo "<p><label>Password: <input type='password' name='password' value='admin123' required></label></p>";
    echo "<p><button type='submit'>Test Login</button></p>";
    echo "</form>";
}

// Quick actions
echo "<h2>6. Quick Actions</h2>";
echo "<p><a href='create-admin-user.php'>Create Admin User</a></p>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
echo "<p><a href='check-database.php'>Check Database</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login Debug - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        form { background: #f5f5f5; padding: 20px; border-radius: 5px; margin: 10px 0; }
        input, button { padding: 8px; margin: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
