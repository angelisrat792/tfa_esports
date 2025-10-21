<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Policy - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .prose p { margin-bottom: 0.75rem; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Refund Policy</h1>
        <div class="prose max-w-none bg-white border border-gray-200 rounded-lg p-6">
            <p>All tournament registrations are paid via wallet. Refunds may be issued at the discretion of admins in case of cancellation or technical issues.</p>
            <h2 class="text-xl font-semibold mt-4">Eligibility</h2>
            <p>Refunds are considered for duplicated charges, cancelled tournaments, or verified failures.</p>
            <h2 class="text-xl font-semibold mt-4">Process</h2>
            <p>Approved refunds are credited back to the user's wallet. Contact support with your registration ID and invoice.</p>
            <h2 class="text-xl font-semibold mt-4">Timeline</h2>
            <p>Processing may take 3–5 business days.</p>
            <p class="text-gray-600 mt-6">Last updated: <?php echo date('F j, Y'); ?></p>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


