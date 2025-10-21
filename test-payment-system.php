<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

echo "<h1>Payment System Test</h1>";

// Initialize payment simulator
$paymentSimulator = new PaymentSimulator($pdo);

// Test 1: Payment Methods
echo "<h2>1. Available Payment Methods</h2>";
$methods = $paymentSimulator->getPaymentMethods();
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Method</th><th>Name</th><th>Icon</th><th>Requires OTP</th></tr>";
foreach ($methods as $key => $method) {
    echo "<tr>";
    echo "<td>" . $key . "</td>";
    echo "<td>" . $method['name'] . "</td>";
    echo "<td><i class='" . $method['icon'] . "'></i></td>";
    echo "<td>" . ($method['requires_otp'] ? 'Yes' : 'No') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test 2: OTP Generation
echo "<h2>2. OTP Generation Test</h2>";
$otp = $paymentSimulator->generateOTP();
echo "<p>Generated OTP: <strong>" . $otp . "</strong></p>";
echo "<p>OTP Verification: " . ($paymentSimulator->verifyOTP($otp, $otp) ? '✅ Valid' : '❌ Invalid') . "</p>";

// Test 3: Card Number Generation
echo "<h2>3. Card Number Generation Test</h2>";
$visaCard = $paymentSimulator->generateCardNumber('visa');
$mastercard = $paymentSimulator->generateCardNumber('mastercard');
echo "<p>Visa Card: " . $visaCard . "</p>";
echo "<p>Mastercard: " . $mastercard . "</p>";

// Test 4: Mobile Number Generation
echo "<h2>4. Mobile Number Generation Test</h2>";
$bdNumber = $paymentSimulator->generateMobileNumber('BD');
$usNumber = $paymentSimulator->generateMobileNumber('US');
echo "<p>Bangladesh: " . $bdNumber . "</p>";
echo "<p>USA: " . $usNumber . "</p>";

// Test 5: Payment Processing
echo "<h2>5. Payment Processing Test</h2>";
$paymentData = [
    'method' => 'visa',
    'amount' => 25.00,
    'currency' => 'USD'
];

$result = $paymentSimulator->processPayment($paymentData);
echo "<h3>Payment Result:</h3>";
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 6: Database Check
echo "<h2>6. Database Tables Check</h2>";
$tables = ['users', 'tournaments', 'registrations', 'settings', 'payment_gateways'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            echo "<p>✅ Table '$table' exists</p>";
        } else {
            echo "<p>❌ Table '$table' missing</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Error checking table '$table': " . $e->getMessage() . "</p>";
    }
}

// Test 7: Sample Tournament Check
echo "<h2>7. Sample Tournament Check</h2>";
try {
    $stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
    $tournament = $stmt->fetch();
    
    if ($tournament) {
        echo "<p>✅ Sample paid tournament found:</p>";
        echo "<ul>";
        echo "<li>ID: " . $tournament['id'] . "</li>";
        echo "<li>Title: " . htmlspecialchars($tournament['title']) . "</li>";
        echo "<li>Entry Fee: " . formatCurrency($tournament['entry_fee']) . "</li>";
        echo "</ul>";
        echo "<p><a href='checkout.php?tournament_id=" . $tournament['id'] . "'>Test Checkout</a></p>";
    } else {
        echo "<p>❌ No paid tournaments found. <a href='admin/tournaments.php'>Create one</a></p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking tournaments: " . $e->getMessage() . "</p>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='admin/dashboard.php'>Admin Dashboard</a></p>";
echo "<p><a href='tournaments.php'>Browse Tournaments</a></p>";
echo "<p><a href='admin/tournaments.php'>Create Tournament</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment System Test - Esports Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
