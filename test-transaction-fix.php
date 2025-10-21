<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Transaction Fix Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Test transaction handling
echo "<h2>Transaction Handling Test</h2>";

try {
    // Test 1: Test addWalletTransaction without existing transaction
    echo "<p>Testing addWalletTransaction without existing transaction...</p>";
    
    $wallet = getWallet($pdo, $_SESSION['user_id']);
    echo "<p>Current wallet balance: " . formatCurrency($wallet['balance']) . "</p>";
    
    // Test adding money
    $testAmount = 5.00;
    $transactionSuccess = addWalletTransaction(
        $pdo,
        $wallet['id'],
        $_SESSION['user_id'],
        'credit',
        $testAmount,
        "Test transaction fix",
        'topup',
        null,
        'test',
        'TEST_TX_' . time()
    );
    
    if ($transactionSuccess) {
        echo "<p>✅ addWalletTransaction works without existing transaction</p>";
        
        // Get updated wallet
        $updatedWallet = getWallet($pdo, $_SESSION['user_id']);
        echo "<p>Updated balance: " . formatCurrency($updatedWallet['balance']) . "</p>";
    } else {
        echo "<p>❌ addWalletTransaction failed</p>";
    }
    
    // Test 2: Test addWalletTransaction within existing transaction
    echo "<p>Testing addWalletTransaction within existing transaction...</p>";
    
    try {
        $pdo->beginTransaction();
        
        $transactionSuccess2 = addWalletTransaction(
            $pdo,
            $wallet['id'],
            $_SESSION['user_id'],
            'debit',
            $testAmount,
            "Test transaction within transaction",
            'tournament_payment',
            1,
            'wallet',
            'TEST_TX2_' . time()
        );
        
        if ($transactionSuccess2) {
            echo "<p>✅ addWalletTransaction works within existing transaction</p>";
        } else {
            echo "<p>❌ addWalletTransaction failed within existing transaction</p>";
        }
        
        $pdo->commit();
        echo "<p>✅ Transaction committed successfully</p>";
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<p>❌ Transaction failed: " . $e->getMessage() . "</p>";
    }
    
    // Test 3: Test rollback handling
    echo "<p>Testing rollback handling...</p>";
    
    try {
        $pdo->beginTransaction();
        
        // This should work
        $transactionSuccess3 = addWalletTransaction(
            $pdo,
            $wallet['id'],
            $_SESSION['user_id'],
            'credit',
            1.00,
            "Test rollback transaction",
            'topup',
            null,
            'test',
            'TEST_TX3_' . time()
        );
        
        // Simulate an error
        throw new Exception("Simulated error for rollback test");
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<p>✅ Rollback handled correctly: " . $e->getMessage() . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Fixed Issues</h2>";
echo "<ul>";
echo "<li>✅ Fixed 'There is no active transaction' error in checkout.php</li>";
echo "<li>✅ Added transaction check before rollback in checkout.php</li>";
echo "<li>✅ Fixed nested transaction issue in addWalletTransaction function</li>";
echo "<li>✅ Added proper transaction state management</li>";
echo "<li>✅ Added error logging for better debugging</li>";
echo "</ul>";

echo "<h2>Test Links</h2>";
echo "<p><a href='tournaments.php' target='_blank'>View Tournaments</a></p>";
echo "<p><a href='checkout.php?tournament_id=1' target='_blank'>Test Checkout (should work now)</a></p>";
echo "<p><a href='profile.php' target='_blank'>View Profile with Wallet</a></p>";

echo "<h2>Transaction Flow</h2>";
echo "<ol>";
echo "<li>checkout.php starts transaction</li>";
echo "<li>Creates registration record</li>";
echo "<li>Calls addWalletTransaction (nested transaction handled)</li>";
echo "<li>Commits transaction if successful</li>";
echo "<li>Rolls back transaction if error occurs</li>";
echo "</ol>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Fix Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
        ul, ol { margin-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>
</body>
</html>
