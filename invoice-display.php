<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$filename = $_GET['filename'] ?? '';
$registrationId = (int)($_GET['registration_id'] ?? 0);

if (!$registrationId) {
    redirect('my-tournaments.php');
}

// Get registration details
$stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name, u.email as user_email,
           t.title as tournament_title, t.start_date, t.prize_pool, t.description,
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
$entryFee = (float)$registration['amount_paid'] / 1.05;
$taxAmount = $entryFee * 0.05;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($registration['tournament_title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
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
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-break { page-break-before: always; }
            body { margin: 0; }
            .invoice-container { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Print Controls -->
    <div class="no-print bg-white shadow-sm border-b p-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-900">Invoice Preview</h1>
            <div class="flex space-x-3">
                <button onclick="window.print()" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                    <i class="fas fa-print mr-2"></i>Print Invoice
                </button>
                <a href="payment-success.php?registration_id=<?= $registrationId ?>" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <!-- Invoice Container -->
    <div class="max-w-4xl mx-auto p-8">
        <div class="invoice-container bg-white shadow-lg rounded-lg p-8">
            <!-- Header -->
            <div class="border-b-2 border-primary-500 pb-6 mb-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-bold text-primary-600 mb-2">Esports Hub</h1>
                        <p class="text-gray-600 text-lg">Premier Tournament Management Platform</p>
                        <div class="mt-2 text-sm text-gray-500">
                            <p>Email: support@esportify.com</p>
                            <p>Phone: +1 (555) 123-4567</p>
                            <p>Website: www.esportify.com</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">INVOICE</h2>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Invoice #:</strong> <?= htmlspecialchars($registration['payment_id']) ?></p>
                            <p><strong>Date:</strong> <?= date('M d, Y', strtotime($registration['payment_date'])) ?></p>
                            <p><strong>Due Date:</strong> <?= date('M d, Y', strtotime($registration['payment_date'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bill To Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-primary-600 mb-3">Bill To:</h3>
                    <div class="text-gray-700">
                        <p class="font-semibold text-lg"><?= htmlspecialchars($registration['user_name']) ?></p>
                        <p><?= htmlspecialchars($registration['user_email']) ?></p>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-600 mb-3">Tournament Details:</h3>
                    <div class="text-gray-700 space-y-1">
                        <p><strong>Tournament:</strong> <?= htmlspecialchars($registration['tournament_title']) ?></p>
                        <p><strong>Game:</strong> <?= htmlspecialchars($registration['game_name']) ?></p>
                        <p><strong>Start Date:</strong> <?= date('M d, Y H:i', strtotime($registration['start_date'])) ?></p>
                        <p><strong>Prize Pool:</strong> <?= formatCurrency($registration['prize_pool']) ?></p>
                        <p><strong>Type:</strong> <?= ucfirst($registration['registration_type']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Payment Details Table -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-primary-600 mb-4">Payment Details:</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border border-gray-300 px-4 py-3 text-left font-semibold text-gray-700">Description</th>
                                <th class="border border-gray-300 px-4 py-3 text-right font-semibold text-gray-700">Amount</th>
                                <th class="border border-gray-300 px-4 py-3 text-right font-semibold text-gray-700">Tax (5%)</th>
                                <th class="border border-gray-300 px-4 py-3 text-right font-semibold text-gray-700">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-3 text-gray-700">Tournament Entry Fee</td>
                                <td class="border border-gray-300 px-4 py-3 text-right text-gray-700"><?= formatCurrency($entryFee) ?></td>
                                <td class="border border-gray-300 px-4 py-3 text-right text-gray-700"><?= formatCurrency($taxAmount) ?></td>
                                <td class="border border-gray-300 px-4 py-3 text-right font-semibold text-gray-900"><?= formatCurrency($registration['amount_paid']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-primary-600 mb-3">Payment Information:</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Method:</span>
                                <span class="font-semibold"><?= ucfirst($registration['payment_method']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Transaction ID:</span>
                                <span class="font-mono text-xs"><?= htmlspecialchars($registration['payment_id']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Status:</span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    <?= ucfirst($registration['payment_status']) ?>
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Date:</span>
                                <span><?= date('M d, Y H:i', strtotime($registration['payment_date'])) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($paymentDetails): ?>
                <div>
                    <h3 class="text-lg font-bold text-primary-600 mb-3">Payment Details:</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-2 text-sm">
                            <?php foreach ($paymentDetails as $key => $value): ?>
                            <div class="flex justify-between">
                                <span class="text-gray-600"><?= ucfirst(str_replace('_', ' ', $key)) ?>:</span>
                                <span class="font-semibold"><?= htmlspecialchars($value) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Terms and Conditions -->
            <div class="border-t pt-6 mb-8">
                <h3 class="text-lg font-bold text-primary-600 mb-3">Terms & Conditions:</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p>• Registration is non-refundable once payment is processed.</p>
                    <p>• Tournament schedule may be subject to change with prior notice.</p>
                    <p>• Participants must follow all tournament rules and regulations.</p>
                    <p>• Prize distribution will be done within 7 days after tournament completion.</p>
                    <p>• Any disputes will be resolved by tournament organizers.</p>
                    <p>• By participating, you agree to our terms of service.</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t pt-6 text-center">
                <h3 class="text-xl font-bold text-primary-600 mb-2">Thank you for your registration!</h3>
                <p class="text-gray-600 mb-4">Good luck in the tournament!</p>
                <div class="text-xs text-gray-500">
                    <p>This is a computer-generated invoice.</p>
                    <p>Generated on <?= date('M d, Y H:i:s') ?></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-print when opened directly
        if (window.location.search.includes('autoprint=1')) {
            window.onload = function() {
                window.print();
            };
        }
    </script>
</body>
</html>
