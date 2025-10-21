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
    <title>Help Center - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .link-card { display: block; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-5xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Help Center</h1>
        <p class="text-gray-700 mb-6">Find guides and resources to get the most out of Esports Hub.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="tournaments.php">
                <h2 class="text-lg font-semibold">Tournaments</h2>
                <p class="text-gray-600 mt-1">How to browse and join tournaments.</p>
            </a>
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="wallet-topup.php">
                <h2 class="text-lg font-semibold">Wallet & Payments</h2>
                <p class="text-gray-600 mt-1">Adding funds and paying via wallet.</p>
            </a>
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="profile.php">
                <h2 class="text-lg font-semibold">Profile & Settings</h2>
                <p class="text-gray-600 mt-1">Managing your account and preferences.</p>
            </a>
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="tournament-schedule.php">
                <h2 class="text-lg font-semibold">Schedules & Brackets</h2>
                <p class="text-gray-600 mt-1">Viewing schedules and match brackets.</p>
            </a>
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="invoice-display.php">
                <h2 class="text-lg font-semibold">Invoices</h2>
                <p class="text-gray-600 mt-1">Accessing and downloading invoices.</p>
            </a>
            <a class="link-card rounded-lg border border-gray-200 bg-white p-5 hover:shadow" href="contact.php">
                <h2 class="text-lg font-semibold">Contact Support</h2>
                <p class="text-gray-600 mt-1">Get in touch with our team.</p>
            </a>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


