<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Admin Panel Test</h1>";

// Test 1: Check if admin user exists
echo "<h2>1. Admin User Check</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role, status FROM users WHERE email = 'admin@esportify.com'");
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
    }
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 2: Check database tables
echo "<h2>2. Database Tables Check</h2>";
$tables = ['users', 'tournaments', 'games', 'registrations', 'teams', 'results', 'coupons', 'support_tickets', 'activity_logs', 'settings', 'payment_gateways'];
$missing_tables = [];

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            echo "<p>✅ Table '$table' exists</p>";
        } else {
            echo "<p>❌ Table '$table' missing</p>";
            $missing_tables[] = $table;
        }
    } catch (Exception $e) {
        echo "<p>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
        $missing_tables[] = $table;
    }
}

if (empty($missing_tables)) {
    echo "<p>✅ All required tables exist</p>";
} else {
    echo "<p>❌ Missing tables: " . implode(', ', $missing_tables) . "</p>";
    echo "<p><a href='setup.php'>Run Database Setup</a></p>";
}

// Test 3: Check admin pages
echo "<h2>3. Admin Pages Check</h2>";
$admin_pages = [
    'admin/dashboard.php' => 'Admin Dashboard',
    'admin/tournaments.php' => 'Tournaments Management',
    'admin/users.php' => 'Users Management',
    'admin/registrations.php' => 'Registrations Management',
    'admin/payments.php' => 'Payments Management',
    'admin/settings.php' => 'Settings Management'
];

foreach ($admin_pages as $page => $name) {
    if (file_exists($page)) {
        echo "<p>✅ $name ($page) exists</p>";
    } else {
        echo "<p>❌ $name ($page) missing</p>";
    }
}

// Test 4: Check functions
echo "<h2>4. Functions Check</h2>";
$functions = ['isLoggedIn', 'isAdmin', 'formatCurrency', 'formatDate', 'sanitizeInput', 'validateEmail', 'logActivity'];

foreach ($functions as $function) {
    if (function_exists($function)) {
        echo "<p>✅ Function '$function' exists</p>";
    } else {
        echo "<p>❌ Function '$function' missing</p>";
    }
}

// Test 5: Test login simulation
echo "<h2>5. Login Simulation Test</h2>";
if ($admin) {
    // Simulate login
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
    } else {
        echo "<p>❌ Login simulation failed</p>";
    }
}

// Test 6: Check settings
echo "<h2>6. Settings Check</h2>";
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings = $stmt->fetchAll();
    
    if ($settings) {
        echo "<p>✅ Settings found:</p>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Key</th><th>Value</th></tr>";
        foreach ($settings as $setting) {
            echo "<tr><td>" . htmlspecialchars($setting['setting_key']) . "</td><td>" . htmlspecialchars($setting['setting_value']) . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ No settings found</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking settings: " . $e->getMessage() . "</p>";
}

// Test 7: Check payment gateways
echo "<h2>7. Payment Gateways Check</h2>";
try {
    $stmt = $pdo->query("SELECT name, display_name, is_active FROM payment_gateways");
    $gateways = $stmt->fetchAll();
    
    if ($gateways) {
        echo "<p>✅ Payment gateways found:</p>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Name</th><th>Display Name</th><th>Active</th></tr>";
        foreach ($gateways as $gateway) {
            echo "<tr><td>" . htmlspecialchars($gateway['name']) . "</td><td>" . htmlspecialchars($gateway['display_name']) . "</td><td>" . ($gateway['is_active'] ? 'Yes' : 'No') . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ No payment gateways found</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking payment gateways: " . $e->getMessage() . "</p>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='admin/dashboard.php'>Admin Dashboard</a></p>";
echo "<p><a href='admin/users.php'>Manage Users</a></p>";
echo "<p><a href='admin/tournaments.php'>Manage Tournaments</a></p>";
echo "<p><a href='admin/registrations.php'>Manage Registrations</a></p>";
echo "<p><a href='admin/payments.php'>Manage Payments</a></p>";
echo "<p><a href='admin/settings.php'>System Settings</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
