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
    <title>Support - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-5xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Support</h1>
        <p class="text-gray-700 mb-6">Welcome to the Support center. Choose a resource below or contact us for help.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="help-center.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">Help Center</h2>
                <p class="text-gray-600 mt-1">Guides, tips, and how-tos for using Esports Hub.</p>
            </a>
            <a href="faq.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">FAQ</h2>
                <p class="text-gray-600 mt-1">Answers to frequently asked questions.</p>
            </a>
            <a href="terms-of-service.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">Terms of Service</h2>
                <p class="text-gray-600 mt-1">Understand the rules for using our platform.</p>
            </a>
            <a href="privacy-policy.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">Privacy Policy</h2>
                <p class="text-gray-600 mt-1">Learn how we handle your data.</p>
            </a>
            <a href="refund-policy.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">Refund Policy</h2>
                <p class="text-gray-600 mt-1">Information about refunds and cancellations.</p>
            </a>
            <a href="contact.php" class="block rounded-lg border border-gray-200 bg-white p-5 hover:shadow">
                <h2 class="text-xl font-semibold">Contact Us</h2>
                <p class="text-gray-600 mt-1">Reach our support team for assistance.</p>
            </a>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


