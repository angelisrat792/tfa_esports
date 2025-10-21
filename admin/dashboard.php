<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Get dashboard statistics
$stats = [];

// Total tournaments
$stmt = $pdo->query("SELECT COUNT(*) as total FROM tournaments");
$stats['total_tournaments'] = $stmt->fetch()['total'];

// Total users
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$stats['total_users'] = $stmt->fetch()['total'];

// Total registrations
$stmt = $pdo->query("SELECT COUNT(*) as total FROM registrations");
$stats['total_registrations'] = $stmt->fetch()['total'];

// Total revenue
$stmt = $pdo->query("SELECT COALESCE(SUM(amount_paid), 0) as total FROM registrations WHERE payment_status = 'paid'");
$stats['total_revenue'] = $stmt->fetch()['total'];

// Recent tournaments
$stmt = $pdo->query("
    SELECT t.*, g.name as game_name, COUNT(r.id) as registered_count
    FROM tournaments t
    LEFT JOIN games g ON t.game_id = g.id
    LEFT JOIN registrations r ON t.id = r.tournament_id
    GROUP BY t.id
    ORDER BY t.created_at DESC
    LIMIT 5
");
$recent_tournaments = $stmt->fetchAll();

// Recent users
$stmt = $pdo->query("
    SELECT * FROM users 
    WHERE role = 'user' 
    ORDER BY created_at DESC 
    LIMIT 5
");
$recent_users = $stmt->fetchAll();

// Recent registrations
$stmt = $pdo->query("
    SELECT r.*, u.name as user_name, t.title as tournament_title
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN tournaments t ON r.tournament_id = t.id
    ORDER BY r.registration_date DESC
    LIMIT 10
");
$recent_registrations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Esports Hub</title>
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
    <nav class="bg-white dark:bg-gray-800 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="../index.php" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900 dark:text-white">Esports Hub</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Admin</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="../index.php" class="text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                        <i class="fas fa-home mr-1"></i>View Site
                    </a>
                    <a href="../logout.php" class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Admin Sidebar -->
    <div class="flex">
        <div class="w-64 bg-white dark:bg-gray-800 shadow-lg min-h-screen">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Admin Panel</h2>
                <nav class="space-y-2">
                    <a href="dashboard.php" class="flex items-center px-4 py-2 bg-primary-100 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300 rounded-lg">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="tournaments.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-trophy mr-3"></i>Tournaments
                    </a>
                    <a href="users.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-users mr-3"></i>Users
                    </a>
                    <a href="registrations.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-clipboard-list mr-3"></i>Registrations
                    </a>
                    <a href="payments.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-credit-card mr-3"></i>Payments
                    </a>
                    <a href="wallet-management.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-wallet mr-3"></i>Wallet Management
                    </a>
                    <a href="schedule-management.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-calendar-alt mr-3"></i>Schedule Management
                    </a>
                    <a href="tournament-images.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-image mr-3"></i>Tournament Images
                    </a>
                    <a href="settings.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-cog mr-3"></i>Settings
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Dashboard Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Admin Dashboard</h1>
                <p class="text-gray-600 dark:text-gray-300">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>!</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 dark:bg-blue-900/20 rounded-lg">
                            <i class="fas fa-trophy text-blue-600 dark:text-blue-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600 dark:text-gray-300">Total Tournaments</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $stats['total_tournaments'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 dark:bg-green-900/20 rounded-lg">
                            <i class="fas fa-users text-green-600 dark:text-green-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600 dark:text-gray-300">Total Users</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $stats['total_users'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 dark:bg-purple-900/20 rounded-lg">
                            <i class="fas fa-clipboard-list text-purple-600 dark:text-purple-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600 dark:text-gray-300">Total Registrations</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $stats['total_registrations'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg">
                            <i class="fas fa-dollar-sign text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600 dark:text-gray-300">Total Revenue</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= formatCurrency($stats['total_revenue']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Quick Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="tournaments.php" class="flex items-center p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg hover:bg-primary-100 dark:hover:bg-primary-900/30 transition-colors duration-300">
                        <i class="fas fa-plus text-primary-600 dark:text-primary-400 text-xl mr-3"></i>
                        <span class="text-primary-700 dark:text-primary-300 font-medium">Create Tournament</span>
                    </a>
                    <a href="users.php" class="flex items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition-colors duration-300">
                        <i class="fas fa-user-plus text-green-600 dark:text-green-400 text-xl mr-3"></i>
                        <span class="text-green-700 dark:text-green-300 font-medium">Manage Users</span>
                    </a>
                    <a href="registrations.php" class="flex items-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition-colors duration-300">
                        <i class="fas fa-clipboard-check text-purple-600 dark:text-purple-400 text-xl mr-3"></i>
                        <span class="text-purple-700 dark:text-purple-300 font-medium">Review Registrations</span>
                    </a>
                    <a href="settings.php" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-300">
                        <i class="fas fa-cog text-gray-600 dark:text-gray-400 text-xl mr-3"></i>
                        <span class="text-gray-700 dark:text-gray-300 font-medium">System Settings</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Tournaments -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Recent Tournaments</h2>
                        <a href="tournaments.php" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 text-sm font-semibold">
                            View All
                        </a>
                    </div>
                    
                    <div class="space-y-4">
                        <?php foreach($recent_tournaments as $tournament): ?>
                        <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($tournament['title']) ?></h3>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 dark:text-gray-300 mt-1">
                                        <span><?= htmlspecialchars($tournament['game_name']) ?></span>
                                        <span><?= formatDate($tournament['created_at'], 'M d, Y') ?></span>
                                        <span><?= $tournament['registered_count'] ?> registered</span>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full <?= $tournament['status'] === 'upcoming' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' ?>">
                                    <?= ucfirst($tournament['status']) ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Recent Users</h2>
                        <a href="users.php" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 text-sm font-semibold">
                            View All
                        </a>
                    </div>
                    
                    <div class="space-y-4">
                        <?php foreach($recent_users as $user): ?>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($user['name']) ?></h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300"><?= htmlspecialchars($user['email']) ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Joined <?= formatDate($user['created_at'], 'M d, Y') ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Registrations -->
            <div class="mt-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Recent Registrations</h2>
                        <a href="registrations.php" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 text-sm font-semibold">
                            View All
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tournament</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                <?php foreach($recent_registrations as $registration): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($registration['user_name']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white"><?= htmlspecialchars($registration['tournament_title']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300">
                                            <?= ucfirst($registration['registration_type']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?= $registration['status'] === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300' ?>">
                                            <?= ucfirst($registration['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        <?= formatDate($registration['registration_date'], 'M d, Y') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dark mode toggle
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
        }

        // Load dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
