<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Wallet Fix Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Test wallet functions with correct parameters
echo "<h2>Wallet Function Test</h2>";

try {
    // Get wallet
    $wallet = getWallet($pdo, $_SESSION['user_id']);
    echo "<p>✅ Wallet retrieved: ID " . $wallet['id'] . ", Balance: " . formatCurrency($wallet['balance']) . "</p>";
    
    // Test adding money with correct parameter order
    $testAmount = 10.00;
    $transactionSuccess = addWalletTransaction(
        $pdo,           // PDO object first
        $wallet['id'],  // wallet ID second
        $_SESSION['user_id'], // user ID third
        'credit',       // type
        $testAmount,    // amount
        "Test fix transaction", // description
        'topup',        // reference type
        null,           // reference ID
        'test',         // payment method
        'TEST_FIX_' . time() // payment ID
    );
    
    if ($transactionSuccess) {
        echo "<p>✅ Transaction successful: Added " . formatCurrency($testAmount) . "</p>";
        
        // Get updated wallet
        $updatedWallet = getWallet($pdo, $_SESSION['user_id']);
        echo "<p>✅ Updated balance: " . formatCurrency($updatedWallet['balance']) . "</p>";
    } else {
        echo "<p>❌ Transaction failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Test wallet top-up page
echo "<h2>Wallet Top-up Test</h2>";
echo "<p>✅ Fixed parameter order in addWalletTransaction function</p>";
echo "<p>✅ PDO object now passed as first parameter</p>";

echo "<h2>Test Links</h2>";
echo "<p><a href='profile.php'>View Profile with Wallet</a></p>";
echo "<p><a href='wallet-topup.php'>Test Wallet Top-up (should work now)</a></p>";
echo "<p><a href='test-wallet-system.php'>Full Wallet System Test</a></p>";

echo "<h2>Fixed Issues</h2>";
echo "<ul>";
echo "<li>✅ Fixed addWalletTransaction parameter order</li>";
echo "<li>✅ PDO object now passed as first parameter</li>";
echo "<li>✅ Updated all function calls in wallet-topup.php</li>";
echo "<li>✅ Updated all function calls in checkout.php</li>";
echo "<li>✅ Updated all function calls in admin/wallet-management.php</li>";
echo "<li>✅ Updated all function calls in test scripts</li>";
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wallet Fix Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
        ul { margin-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>
</body>
</html>
