<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Wallet System Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Check wallet functions
echo "<h2>Wallet Functions Test</h2>";

// Test getWallet function
$wallet = getWallet($pdo, $_SESSION['user_id']);
echo "<p>✅ Wallet retrieved: ID " . $wallet['id'] . ", Balance: " . formatCurrency($wallet['balance']) . "</p>";

// Test hasSufficientBalance function
$hasBalance = hasSufficientBalance($pdo, $_SESSION['user_id'], 10.00);
echo "<p>✅ Has sufficient balance for $10: " . ($hasBalance ? 'YES' : 'NO') . "</p>";

// Test getWalletTransactions function
$transactions = getWalletTransactions($pdo, $_SESSION['user_id'], 5);
echo "<p>✅ Wallet transactions retrieved: " . count($transactions) . " transactions</p>";

// Test 3: Test wallet top-up
echo "<h2>Wallet Top-up Test</h2>";
echo "<p>Testing wallet top-up functionality...</p>";

// Simulate adding money to wallet
$testAmount = 50.00;
$transactionSuccess = addWalletTransaction(
    $pdo,
    $wallet['id'],
    $_SESSION['user_id'],
    'credit',
    $testAmount,
    "Test top-up via PayPal",
    'topup',
    null,
    'paypal',
    'TEST_' . time()
);

if ($transactionSuccess) {
    echo "<p>✅ Test top-up successful: Added " . formatCurrency($testAmount) . "</p>";
    
    // Get updated wallet
    $updatedWallet = getWallet($pdo, $_SESSION['user_id']);
    echo "<p>✅ Updated balance: " . formatCurrency($updatedWallet['balance']) . "</p>";
} else {
    echo "<p>❌ Test top-up failed</p>";
}

// Test 4: Test wallet payment
echo "<h2>Wallet Payment Test</h2>";
echo "<p>Testing wallet payment functionality...</p>";

// Simulate tournament payment
$paymentAmount = 25.00;
$paymentSuccess = addWalletTransaction(
    $pdo,
    $wallet['id'],
    $_SESSION['user_id'],
    'debit',
    $paymentAmount,
    "Test tournament payment",
    'tournament_payment',
    1, // Mock tournament ID
    'wallet',
    'WALLET_' . time()
);

if ($paymentSuccess) {
    echo "<p>✅ Test payment successful: Deducted " . formatCurrency($paymentAmount) . "</p>";
    
    // Get updated wallet
    $finalWallet = getWallet($pdo, $_SESSION['user_id']);
    echo "<p>✅ Final balance: " . formatCurrency($finalWallet['balance']) . "</p>";
} else {
    echo "<p>❌ Test payment failed</p>";
}

// Test 5: Check database tables
echo "<h2>Database Tables Check</h2>";

try {
    // Check wallets table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM wallets");
    $walletCount = $stmt->fetch()['count'];
    echo "<p>✅ Wallets table: $walletCount records</p>";
    
    // Check wallet_transactions table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM wallet_transactions");
    $transactionCount = $stmt->fetch()['count'];
    echo "<p>✅ Wallet transactions table: $transactionCount records</p>";
    
    // Show recent transactions
    $stmt = $pdo->query("
        SELECT wt.*, u.name as user_name 
        FROM wallet_transactions wt 
        JOIN users u ON wt.user_id = u.id 
        ORDER BY wt.created_at DESC 
        LIMIT 5
    ");
    $recentTransactions = $stmt->fetchAll();
    
    echo "<h3>Recent Transactions:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>User</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th></tr>";
    foreach ($recentTransactions as $transaction) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($transaction['user_name']) . "</td>";
        echo "<td>" . htmlspecialchars($transaction['type']) . "</td>";
        echo "<td>" . formatCurrency($transaction['amount']) . "</td>";
        echo "<td>" . htmlspecialchars($transaction['description']) . "</td>";
        echo "<td>" . formatDate($transaction['created_at'], 'M d, Y H:i') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 6: Check if there are tournaments to test with
echo "<h2>Tournament Test</h2>";
$stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
$tournament = $stmt->fetch();

if ($tournament) {
    echo "<p>✅ Found tournament: " . htmlspecialchars($tournament['title']) . " (Entry Fee: $" . $tournament['entry_fee'] . ")</p>";
} else {
    echo "<p>❌ No paid tournaments found. <a href='admin/tournaments.php'>Create a tournament</a> first</p>";
}

echo "<h2>Test Links</h2>";
echo "<p><a href='profile.php'>View Profile with Wallet</a></p>";
echo "<p><a href='checkout.php?tournament_id=" . ($tournament['id'] ?? 1) . "'>Test Checkout with Wallet</a></p>";
echo "<p><a href='admin/wallet-management.php'>Admin Wallet Management</a></p>";
echo "<p><a href='tournaments.php'>Browse Tournaments</a></p>";

echo "<h2>Expected Features</h2>";
echo "<ul>";
echo "<li>✅ Wallet balance display in profile</li>";
echo "<li>✅ Add money to wallet via PayPal, Visa, Mastercard, bKash, Nagad</li>";
echo "<li>✅ Wallet payment for tournament registration</li>";
echo "<li>✅ Admin can add money to user wallets</li>";
echo "<li>✅ Transaction history tracking</li>";
echo "<li>✅ No OTP required for wallet top-up</li>";
echo "<li>✅ Invoice generation for wallet payments</li>";
echo "</ul>";

echo "<h2>Testing Instructions</h2>";
echo "<ol>";
echo "<li>Go to <a href='profile.php'>Profile</a> to see wallet section</li>";
echo "<li>Click 'Add Money' to test wallet top-up</li>";
echo "<li>Try different payment methods (PayPal, Visa, etc.)</li>";
echo "<li>Go to a paid tournament and test wallet payment</li>";
echo "<li>Check admin panel for wallet management</li>";
echo "<li>Verify transaction history</li>";
echo "</ol>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wallet System Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
        ol, ul { margin-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>
</body>
</html>
