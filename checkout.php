<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php?redirect=checkout.php');
}

$error = '';
$success = '';
$paymentMethods = [];

// Get user wallet
$wallet = getWallet($pdo, $_SESSION['user_id']);

// Get tournament details
$tournamentId = (int)($_GET['tournament_id'] ?? 0);
if (!$tournamentId) {
    redirect('tournaments.php');
}

$stmt = $pdo->prepare("
    SELECT t.*, g.name as game_name, 
           COUNT(r.id) as registered_count
    FROM tournaments t 
    LEFT JOIN games g ON t.game_id = g.id 
    LEFT JOIN registrations r ON t.id = r.tournament_id
    WHERE t.id = ? AND t.status = 'upcoming'
    GROUP BY t.id
");
$stmt->execute([$tournamentId]);
$tournament = $stmt->fetch();

if (!$tournament) {
    redirect('tournaments.php');
}

// Check if user already registered
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE user_id = ? AND tournament_id = ?");
$stmt->execute([$_SESSION['user_id'], $tournamentId]);
$existingRegistration = $stmt->fetch();

if ($existingRegistration) {
    if ($existingRegistration['status'] === 'approved') {
        redirect('my-tournaments.php?message=already_registered');
    }
}

$entryFee = (float)$tournament['entry_fee'];
$taxRate = 0.05; // 5% tax
$taxAmount = $entryFee * $taxRate;
$totalAmount = $entryFee + $taxAmount;

// Handle payment processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'process_payment') {
        // Check if user has sufficient wallet balance
        if (!hasSufficientBalance($pdo, $_SESSION['user_id'], $totalAmount)) {
            $error = 'Insufficient wallet balance. Please add money to your wallet first.';
        } else {
            try {
                $pdo->beginTransaction();
                
                // Create registration
                $stmt = $pdo->prepare("
                    INSERT INTO registrations (user_id, tournament_id, registration_type, status, payment_status, amount_paid, payment_method, payment_id, registration_date) 
                    VALUES (?, ?, 'solo', 'approved', 'paid', ?, 'wallet', ?, NOW())
                ");
                
                $transactionId = 'WALLET_' . time() . '_' . $_SESSION['user_id'];
                $stmt->execute([
                    $_SESSION['user_id'],
                    $tournamentId,
                    $totalAmount,
                    $transactionId
                ]);
                
                $registrationId = $pdo->lastInsertId();
                
                // Deduct money from wallet
                $walletTransactionSuccess = addWalletTransaction(
                    $pdo,
                    $wallet['id'],
                    $_SESSION['user_id'],
                    'debit',
                    $totalAmount,
                    "Tournament registration: {$tournament['title']}",
                    'tournament_payment',
                    $registrationId,
                    'wallet',
                    $transactionId
                );
                
                if (!$walletTransactionSuccess) {
                    throw new Exception('Failed to process wallet transaction');
                }
                
                // Log activity
                logActivity($pdo, $_SESSION['user_id'], 'tournament_registration', "Registered for tournament: {$tournament['title']} using wallet");
                
                $pdo->commit();
                
                $success = 'Payment completed successfully using wallet balance!';
                
                // Redirect to success page
                redirect("payment-success.php?registration_id=$registrationId");
                
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = 'Payment failed. Please try again.';
                error_log('Checkout error: ' . $e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?= htmlspecialchars($tournament['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Complete Your Registration</h1>
                <p class="text-gray-600 dark:text-gray-300">Secure payment for tournament entry</p>
            </div>

            <!-- Alerts -->
            <?php if ($success): ?>
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Tournament Details -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Tournament Details</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-trophy text-primary-600 dark:text-primary-400 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($tournament['title']) ?></h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300"><?= htmlspecialchars($tournament['game_name']) ?></p>
                            </div>
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Start Date:</span>
                                <span class="text-gray-900 dark:text-white"><?= formatDate($tournament['start_date'], 'M d, Y H:i') ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Prize Pool:</span>
                                <span class="text-gray-900 dark:text-white font-semibold"><?= formatCurrency($tournament['prize_pool']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Participants:</span>
                                <span class="text-gray-900 dark:text-white"><?= $tournament['registered_count'] ?><?= $tournament['max_participants'] ? " / {$tournament['max_participants']}" : '' ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Payment Summary</h2>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Entry Fee:</span>
                            <span class="text-gray-900 dark:text-white"><?= formatCurrency($entryFee) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Tax (5%):</span>
                            <span class="text-gray-900 dark:text-white"><?= formatCurrency($taxAmount) ?></span>
                        </div>
                        <hr class="border-gray-200 dark:border-gray-600">
                        <div class="flex justify-between text-lg font-semibold">
                            <span class="text-gray-900 dark:text-white">Total:</span>
                            <span class="text-primary-600 dark:text-primary-400"><?= formatCurrency($totalAmount) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wallet Payment -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mt-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Payment Method</h2>
                
                <form id="paymentForm" method="POST">
                    <input type="hidden" name="action" value="process_payment">
                    
                    <!-- Wallet Balance Display -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 mb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-white text-lg font-semibold">Wallet Balance</h3>
                                <p class="text-green-100 text-sm">Available for tournament registration</p>
                            </div>
                            <div class="text-right">
                                <p class="text-white text-3xl font-bold"><?= formatCurrency($wallet['balance']) ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method Selection -->
                    <div class="mb-6">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_method" value="wallet" class="sr-only peer" checked>
                            <div class="p-4 border-2 border-primary-500 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-wallet text-2xl text-green-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">Wallet Payment</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Pay using your wallet balance</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Insufficient Balance Warning -->
                    <?php if ($wallet['balance'] < $totalAmount): ?>
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-red-800 dark:text-red-300">Insufficient Balance</h3>
                                <p class="text-red-700 dark:text-red-300 text-sm">
                                    You need <?= formatCurrency($totalAmount - $wallet['balance']) ?> more to register for this tournament.
                                    <a href="profile.php" class="underline hover:no-underline">Add money to your wallet</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-4">
                        <a href="tournament-detail.php?id=<?= $tournamentId ?>" 
                           class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-300">
                            Cancel
                        </a>
                        <button type="submit" id="payBtn" 
                                class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-lg transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                <?= $wallet['balance'] < $totalAmount ? 'disabled' : '' ?>>
                            <i class="fas fa-wallet mr-2"></i>Pay <?= formatCurrency($totalAmount) ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const paymentForm = document.getElementById('paymentForm');
        const payBtn = document.getElementById('payBtn');
        
        // Handle form submission
        paymentForm.addEventListener('submit', function(e) {
            // Show simulation message before submission
            alert('Processing wallet payment...\n\nThis is a dummy payment simulation for testing purposes.');
            
            payBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            payBtn.disabled = true;
        });
    </script>
</body>
</html>
