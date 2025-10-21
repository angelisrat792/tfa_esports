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
    <title>FAQ - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h1>

        <div class="space-y-4">
            <details class="bg-white rounded-lg border border-gray-200 p-4">
                <summary class="font-semibold cursor-pointer">How do I join a tournament?</summary>
                <p class="mt-2 text-gray-700">Browse tournaments on the Tournaments page, open a tournament, and click Register. Ensure your wallet has sufficient balance.</p>
            </details>
            <details class="bg-white rounded-lg border border-gray-200 p-4">
                <summary class="font-semibold cursor-pointer">How do wallet top-ups work?</summary>
                <p class="mt-2 text-gray-700">Use the Wallet Top-up page to add funds via the simulated methods. Funds are then used for registrations.</p>
            </details>
            <details class="bg-white rounded-lg border border-gray-200 p-4">
                <summary class="font-semibold cursor-pointer">Where can I find my invoices?</summary>
                <p class="mt-2 text-gray-700">Invoices are available after successful registration via the Invoice page and can be downloaded as PDF.</p>
            </details>
            <details class="bg-white rounded-lg border border-gray-200 p-4">
                <summary class="font-semibold cursor-pointer">Who do I contact for support?</summary>
                <p class="mt-2 text-gray-700">Visit the Help Center or the Contact page to reach our support team.</p>
            </details>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


