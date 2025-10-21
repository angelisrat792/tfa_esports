<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$registrationId = (int)($_GET['registration_id'] ?? 0);
if (!$registrationId) {
    redirect('my-tournaments.php');
}

// Get registration details
$stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name, u.email as user_email,
           t.title as tournament_title, t.start_date, t.prize_pool,
           g.name as game_name
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN tournaments t ON r.tournament_id = t.id
    LEFT JOIN games g ON t.game_id = g.id
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->execute([$registrationId, $_SESSION['user_id']]);
$registration = $stmt->fetch();

if (!$registration) {
    redirect('my-tournaments.php');
}

$paymentDetails = json_decode($registration['payment_details'], true);
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Esports Hub</title>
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
        <div class="max-w-2xl mx-auto">
            <!-- Success Message -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-green-100 dark:bg-green-900/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 dark:text-green-400 text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Payment Successful!</h1>
                <p class="text-gray-600 dark:text-gray-300">Your tournament registration has been confirmed</p>
                <p class="text-sm text-blue-600 dark:text-blue-400 mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    This was a dummy payment simulation for testing purposes.
                </p>
            </div>

            <!-- Registration Details -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Registration Details</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Tournament:</span>
                        <span class="text-gray-900 dark:text-white font-semibold"><?= htmlspecialchars($registration['tournament_title']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Game:</span>
                        <span class="text-gray-900 dark:text-white"><?= htmlspecialchars($registration['game_name']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Start Date:</span>
                        <span class="text-gray-900 dark:text-white"><?= formatDate($registration['start_date'], 'M d, Y H:i') ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Prize Pool:</span>
                        <span class="text-gray-900 dark:text-white font-semibold"><?= formatCurrency($registration['prize_pool']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Registration Type:</span>
                        <span class="text-gray-900 dark:text-white"><?= ucfirst($registration['registration_type']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Status:</span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300 text-xs rounded-full">
                            <?= ucfirst($registration['status']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Payment Details</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Amount Paid:</span>
                        <span class="text-gray-900 dark:text-white font-semibold text-lg"><?= formatCurrency($registration['amount_paid']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Payment Method:</span>
                        <span class="text-gray-900 dark:text-white"><?= ucfirst($registration['payment_method']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Transaction ID:</span>
                        <span class="text-gray-900 dark:text-white font-mono text-sm"><?= htmlspecialchars($registration['payment_id']) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                        <span class="text-gray-600 dark:text-gray-300">Payment Date:</span>
                        <span class="text-gray-900 dark:text-white"><?= formatDate($registration['payment_date'], 'M d, Y H:i') ?></span>
                    </div>
                    
                    <?php if ($paymentDetails): ?>
                    <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Payment Information:</h3>
                        <div class="space-y-2 text-sm">
                            <?php foreach ($paymentDetails as $key => $value): ?>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300"><?= ucfirst(str_replace('_', ' ', $key)) ?>:</span>
                                <span class="text-gray-900 dark:text-white"><?= htmlspecialchars($value) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="generate-invoice.php?registration_id=<?= $registrationId ?>" 
                   class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300 text-center">
                    <i class="fas fa-download mr-2"></i>Download Invoice
                </a>
                
                <a href="my-tournaments.php" 
                   class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300 text-center">
                    <i class="fas fa-list mr-2"></i>My Tournaments
                </a>
                
                <a href="tournaments.php" 
                   class="border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-bold py-3 px-6 rounded-lg transition-colors duration-300 text-center">
                    <i class="fas fa-trophy mr-2"></i>Browse Tournaments
                </a>
            </div>

            <!-- Next Steps -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 mt-8">
                <h3 class="font-semibold text-blue-800 dark:text-blue-300 mb-2">What's Next?</h3>
                <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                    <li>• You will receive a confirmation email shortly</li>
                    <li>• Tournament details and schedule will be shared 24 hours before the event</li>
                    <li>• Make sure to join the tournament on time</li>
                    <li>• Check your dashboard for any updates</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
