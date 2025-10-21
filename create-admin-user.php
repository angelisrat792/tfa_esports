<?php
require_once 'config/database.php';

echo "<h1>Create Admin User</h1>";

try {
    // Check if admin user already exists
    $stmt = $pdo->query("SELECT id, name, email FROM users WHERE email = 'admin@esportify.com'");
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        echo "<p>❌ Admin user already exists:</p>";
        echo "<pre>";
        print_r($existingAdmin);
        echo "</pre>";
        echo "<p><a href='login.php'>Go to Login</a></p>";
    } else {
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
            echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
            echo "<h3>Admin Account Details:</h3>";
            echo "<p><strong>ID:</strong> " . $adminId . "</p>";
            echo "<p><strong>Name:</strong> " . $name . "</p>";
            echo "<p><strong>Email:</strong> " . $email . "</p>";
            echo "<p><strong>Password:</strong> admin123</p>";
            echo "<p><strong>Role:</strong> admin</p>";
            echo "<p><strong>Status:</strong> active</p>";
            echo "</div>";
            
            echo "<p><a href='login.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login</a></p>";
            echo "<p><a href='admin/dashboard.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Dashboard</a></p>";
        } else {
            echo "<p>❌ Failed to create admin user</p>";
        }
    }
    
    // Show all admin users
    echo "<h2>All Admin Users</h2>";
    $stmt = $pdo->query("SELECT id, name, email, role, status, created_at FROM users WHERE role = 'admin' ORDER BY id");
    $admins = $stmt->fetchAll();
    
    if ($admins) {
        echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f8f9fa;'>";
        echo "<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th>";
        echo "</tr>";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>" . $admin['id'] . "</td>";
            echo "<td>" . htmlspecialchars($admin['name']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
            echo "<td>" . $admin['role'] . "</td>";
            echo "<td>" . $admin['status'] . "</td>";
            echo "<td>" . $admin['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No admin users found</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure the database is set up properly. <a href='setup.php'>Run Database Setup</a></p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin User - Esports Hub</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f8f9fa;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin: 20px 0;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 12px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold;
        }
        a { 
            color: #007cba; 
            text-decoration: none; 
            display: inline-block;
            margin: 5px 0;
        }
        a:hover { 
            text-decoration: underline; 
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Admin Account Creator</h1>
        
        <div style="background: #e7f3ff; border: 1px solid #b3d9ff; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3>📋 Instructions:</h3>
            <ol>
                <li>Click the button below to create the admin account</li>
                <li>Use the credentials to login</li>
                <li>Access the admin dashboard to manage the platform</li>
            </ol>
        </div>
        
        <p><a href="index.php">← Back to Homepage</a></p>
        <p><a href="login.php">← Go to Login</a></p>
        <p><a href="admin/dashboard.php">← Admin Dashboard</a></p>
    </div>
</body>
</html>
