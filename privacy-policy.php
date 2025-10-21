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
    <title>Privacy Policy - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .prose p { margin-bottom: 0.75rem; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Privacy Policy</h1>
        <div class="prose max-w-none bg-white border border-gray-200 rounded-lg p-6">
            <p>Your privacy is important to us. This policy explains what data we collect and how we use it.</p>
            <h2 class="text-xl font-semibold mt-4">1. Information We Collect</h2>
            <p>Account data, profile details, tournament registrations, wallet transactions, and uploaded images.</p>
            <h2 class="text-xl font-semibold mt-4">2. How We Use Information</h2>
            <p>To operate and improve Esports Hub, provide support, and comply with legal obligations.</p>
            <h2 class="text-xl font-semibold mt-4">3. Data Sharing</h2>
            <p>We do not sell personal data. We may share with service providers as needed to operate the platform.</p>
            <h2 class="text-xl font-semibold mt-4">4. Data Security</h2>
            <p>We use reasonable measures, including password hashing and prepared statements, to protect data.</p>
            <h2 class="text-xl font-semibold mt-4">5. Your Rights</h2>
            <p>You may access, update, or delete your account information. Contact support for assistance.</p>
            <p class="text-gray-600 mt-6">Last updated: <?php echo date('F j, Y'); ?></p>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


