<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

echo "<h1>Payment Methods Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . "</p>";

// Test 2: Check payment methods
$paymentSimulator = new PaymentSimulator($pdo);
$paymentMethods = $paymentSimulator->getPaymentMethods();

echo "<h2>Payment Methods Configuration</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Method</th><th>Name</th><th>Requires OTP</th><th>Requires Card</th><th>Requires Phone</th><th>Requires Email</th><th>Simulation Type</th></tr>";

foreach ($paymentMethods as $method => $details) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($method) . "</td>";
    echo "<td>" . htmlspecialchars($details['name']) . "</td>";
    echo "<td>" . ($details['requires_otp'] ? '✅' : '❌') . "</td>";
    echo "<td>" . ($details['requires_card'] ? '✅' : '❌') . "</td>";
    echo "<td>" . ($details['requires_phone'] ? '✅' : '❌') . "</td>";
    echo "<td>" . ($details['requires_email'] ? '✅' : '❌') . "</td>";
    echo "<td>" . htmlspecialchars($details['simulation_type']) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test 3: Check if there are tournaments to test with
$stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
$tournament = $stmt->fetch();

if (!$tournament) {
    echo "<p>❌ No paid tournaments found. <a href='admin/tournaments.php'>Create a tournament</a> first</p>";
    exit;
}

echo "<p>✅ Found tournament: " . htmlspecialchars($tournament['title']) . " (Entry Fee: $" . $tournament['entry_fee'] . ")</p>";

// Test 4: Test different payment method requirements
echo "<h2>Payment Method Requirements Test</h2>";

echo "<h3>1. PayPal (Email Required)</h3>";
echo "<p>✅ Requires: Email</p>";
echo "<p>❌ Does NOT require: OTP, Card, Phone</p>";

echo "<h3>2. Visa/Mastercard (Card Details + OTP Required)</h3>";
echo "<p>✅ Requires: Card Number, Expiry Date, CVV, OTP</p>";
echo "<p>❌ Does NOT require: Phone, Email</p>";

echo "<h3>3. bKash/Nagad (Phone + OTP Required)</h3>";
echo "<p>✅ Requires: Phone Number, OTP</p>";
echo "<p>❌ Does NOT require: Card, Email</p>";

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=" . $tournament['id'] . "'>Test Checkout Page</a></p>";
echo "<p><a href='test-otp-ajax.php'>Test OTP AJAX</a></p>";
echo "<p><a href='tournaments.php'>Browse Tournaments</a></p>";

echo "<h2>Testing Instructions</h2>";
echo "<ol>";
echo "<li>Click 'Test Checkout Page' to test the actual checkout flow</li>";
echo "<li>Try each payment method:</li>";
echo "<ul>";
echo "<li><strong>PayPal:</strong> Enter email, no OTP needed</li>";
echo "<li><strong>Visa/Mastercard:</strong> Enter card number, expiry date, CVV, then OTP</li>";
echo "<li><strong>bKash/Nagad:</strong> Enter phone number, then OTP</li>";
echo "</ul>";
echo "<li>Check browser console for OTP (for testing)</li>";
echo "<li>Complete payment process</li>";
echo "</ol>";

echo "<h2>Expected Behavior</h2>";
echo "<ul>";
echo "<li>✅ Different input fields show based on payment method</li>";
echo "<li>✅ Card number auto-formats (spaces every 4 digits)</li>";
echo "<li>✅ Expiry date auto-formats (MM/YY)</li>";
echo "<li>✅ CVV only accepts numbers</li>";
echo "<li>✅ Phone number validation for mobile payments</li>";
echo "<li>✅ Email validation for PayPal</li>";
echo "<li>✅ No page reload when sending OTP</li>";
echo "<li>✅ Proper validation messages</li>";
echo "</ul>";

echo "<h2>Payment Method Icons</h2>";
echo "<ul>";
foreach ($paymentMethods as $method => $details) {
    echo "<li><i class='" . $details['icon'] . "'></i> " . $details['name'] . " - " . $details['description'] . "</li>";
}
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Methods Test - Esports Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        .icon { margin-right: 5px; }
    </style>
</head>
<body>
</body>
</html>
