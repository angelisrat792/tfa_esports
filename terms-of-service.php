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
    <title>Terms of Service - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .prose p { margin-bottom: 0.75rem; }
    </style>
    </head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Terms of Service</h1>
        <div class="prose max-w-none bg-white border border-gray-200 rounded-lg p-6">
            <p>These Terms of Service ("Terms") govern your use of Esports Hub. By creating an account or using the platform, you agree to these Terms.</p>
            <h2 class="text-xl font-semibold mt-4">1. Use of Service</h2>
            <p>You agree to use the platform responsibly and comply with all applicable laws.</p>
            <h2 class="text-xl font-semibold mt-4">2. Accounts</h2>
            <p>You are responsible for maintaining the confidentiality of your account and password.</p>
            <h2 class="text-xl font-semibold mt-4">3. Payments</h2>
            <p>All payments are processed via the in-app wallet. See Refund Policy for details on refunds.</p>
            <h2 class="text-xl font-semibold mt-4">4. Content</h2>
            <p>Do not upload illegal or infringing content. You grant us a license to display uploaded content as part of the service.</p>
            <h2 class="text-xl font-semibold mt-4">5. Termination</h2>
            <p>We may suspend or terminate accounts that violate these Terms.</p>
            <h2 class="text-xl font-semibold mt-4">6. Changes</h2>
            <p>We may update these Terms. Continued use after changes indicates acceptance.</p>
            <p class="text-gray-600 mt-6">Last updated: <?php echo date('F j, Y'); ?></p>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


