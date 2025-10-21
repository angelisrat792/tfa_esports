<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user wallet
$wallet = getWallet($pdo, $user_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $paymentMethod = $_POST['payment_method'] ?? '';
    
    // Validation
    if ($amount <= 0) {
        $error = 'Please enter a valid amount.';
    } elseif (!in_array($paymentMethod, ['paypal', 'visa', 'mastercard', 'bkash', 'nagad'])) {
        $error = 'Please select a valid payment method.';
    } else {
        // Simulate payment processing
        $paymentSimulator = new PaymentSimulator($pdo);
        $paymentData = [
            'method' => $paymentMethod,
            'amount' => $amount,
            'currency' => 'USD'
        ];
        
        $result = $paymentSimulator->processPayment($paymentData);
        
        if ($result['success']) {
            // Add money to wallet
            $transactionSuccess = addWalletTransaction(
                $pdo,
                $wallet['id'],
                $user_id,
                'credit',
                $amount,
                "Wallet top-up via " . ucfirst($paymentMethod),
                'topup',
                null,
                $paymentMethod,
                $result['transaction_id']
            );
            
            if ($transactionSuccess) {
                $success = "Successfully added " . formatCurrency($amount) . " to your wallet!";
                
                // Log activity
                logActivity($pdo, $user_id, 'wallet_topup', "Added " . formatCurrency($amount) . " to wallet via " . $paymentMethod);
                
                // Redirect to profile with success message
                redirect('profile.php?success=' . urlencode($success));
            } else {
                $error = 'Payment processed but failed to add money to wallet. Please contact support.';
            }
        } else {
            $error = 'Payment failed: ' . $result['message'];
        }
    }
}

// If there's an error, redirect back to profile
if ($error) {
    redirect('profile.php?error=' . urlencode($error));
}
?>
