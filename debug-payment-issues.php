<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

echo "<h1>Payment Issues Debug</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Check payment simulator
$paymentSimulator = new PaymentSimulator($pdo);
$paymentMethods = $paymentSimulator->getPaymentMethods();

echo "<h2>Payment Methods Test</h2>";
foreach ($paymentMethods as $method => $details) {
    echo "<p><strong>$method:</strong> " . $details['name'] . " (OTP: " . ($details['requires_otp'] ? 'Yes' : 'No') . ")</p>";
}

// Test 3: Test OTP generation and verification
echo "<h2>OTP Test</h2>";
$otp = $paymentSimulator->generateOTP();
echo "<p>✅ Generated OTP: $otp</p>";

$verifyResult = $paymentSimulator->verifyOTP($otp, $otp);
echo "<p>✅ OTP Verification: " . ($verifyResult ? 'PASS' : 'FAIL') . "</p>";

// Test 4: Test payment processing
echo "<h2>Payment Processing Test</h2>";
$paymentData = [
    'method' => 'paypal',
    'amount' => 10.00,
    'currency' => 'USD'
];

$result = $paymentSimulator->processPayment($paymentData);
echo "<p>✅ Payment Processing: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "</p>";
if ($result['success']) {
    echo "<p>Transaction ID: " . $result['transaction_id'] . "</p>";
} else {
    echo "<p>Error: " . $result['message'] . "</p>";
}

// Test 5: Test database registration
echo "<h2>Database Registration Test</h2>";
try {
    // Check if registrations table exists and has correct structure
    $stmt = $pdo->query("DESCRIBE registrations");
    $columns = $stmt->fetchAll();
    
    echo "<p>✅ Registrations table structure:</p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>" . $column['Field'] . " (" . $column['Type'] . ")</li>";
    }
    echo "</ul>";
    
    // Test insert
    $testData = [
        'user_id' => $_SESSION['user_id'],
        'tournament_id' => 1, // Assuming tournament ID 1 exists
        'registration_type' => 'solo',
        'status' => 'approved',
        'payment_status' => 'paid',
        'amount_paid' => 10.00,
        'payment_method' => 'paypal',
        'payment_id' => 'test_' . time(),
        'payment_details' => json_encode(['test' => 'data'])
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO registrations (user_id, tournament_id, registration_type, status, payment_status, amount_paid, payment_method, payment_id, payment_details, registration_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $testData['user_id'],
        $testData['tournament_id'],
        $testData['registration_type'],
        $testData['status'],
        $testData['payment_status'],
        $testData['amount_paid'],
        $testData['payment_method'],
        $testData['payment_id'],
        $testData['payment_details']
    ]);
    
    if ($result) {
        $registrationId = $pdo->lastInsertId();
        echo "<p>✅ Test registration created successfully (ID: $registrationId)</p>";
        
        // Clean up test data
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
        $stmt->execute([$registrationId]);
        echo "<p>✅ Test registration cleaned up</p>";
    } else {
        echo "<p>❌ Test registration failed</p>";
    }
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 6: Test OTP session storage
echo "<h2>OTP Session Test</h2>";
$sessionKey = 'otp_paypal_' . $_SESSION['user_id'];
$_SESSION[$sessionKey] = $otp;
echo "<p>✅ OTP stored in session: " . $_SESSION[$sessionKey] . "</p>";

$storedOtp = $_SESSION[$sessionKey] ?? '';
$verifyResult = $paymentSimulator->verifyOTP($otp, $storedOtp);
echo "<p>✅ Session OTP Verification: " . ($verifyResult ? 'PASS' : 'FAIL') . "</p>";

// Test 7: Check tournament availability
echo "<h2>Tournament Test</h2>";
$stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
$tournament = $stmt->fetch();

if ($tournament) {
    echo "<p>✅ Found tournament: " . htmlspecialchars($tournament['title']) . " (ID: " . $tournament['id'] . ", Fee: $" . $tournament['entry_fee'] . ")</p>";
} else {
    echo "<p>❌ No paid tournaments found</p>";
}

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=" . ($tournament['id'] ?? 1) . "'>Test Checkout</a></p>";
echo "<p><a href='test-payment-methods.php'>Payment Methods Test</a></p>";

echo "<h2>Common Issues and Solutions</h2>";
echo "<ul>";
echo "<li><strong>PayPal 'Payment processed but registration failed':</strong> Check database connection and registrations table structure</li>";
echo "<li><strong>Card/Mobile 'Failed to send OTP':</strong> Check OTP generation and session storage</li>";
echo "<li><strong>OTP verification issues:</strong> Check session key format and OTP comparison</li>";
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Issues Debug - Esports Hub</title>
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
