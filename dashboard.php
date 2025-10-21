<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user's tournaments
$user_tournaments = getUserTournaments($pdo, $user_id);

// Get recent activity
$activity_stmt = $pdo->prepare("
    SELECT action, details, created_at 
    FROM activity_logs 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$activity_stmt->execute([$user_id]);
$recent_activity = $activity_stmt->fetchAll();

// Get user stats
$stats_stmt = $pdo->prepare("
    SELECT 
        COUNT(r.id) as total_registrations,
        COUNT(CASE WHEN r.status = 'approved' THEN 1 END) as approved_registrations,
        COUNT(CASE WHEN t.status = 'completed' THEN 1 END) as completed_tournaments,
        COALESCE(SUM(r.amount_paid), 0) as total_spent
    FROM registrations r
    LEFT JOIN tournaments t ON r.tournament_id = t.id
    WHERE r.user_id = ?
");
$stats_stmt->execute([$user_id]);
$user_stats = $stats_stmt->fetch();

// Get upcoming tournaments
$upcoming_stmt = $pdo->prepare("
    SELECT t.*, g.name as game_name, r.registration_date
    FROM registrations r
    JOIN tournaments t ON r.tournament_id = t.id
    LEFT JOIN games g ON t.game_id = g.id
    WHERE r.user_id = ? AND r.status = 'approved' AND t.status = 'upcoming'
    ORDER BY t.start_date ASC
    LIMIT 5
");
$upcoming_stmt->execute([$user_id]);
$upcoming_tournaments = $upcoming_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Esports Hub</title>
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

    <!-- Dashboard Header -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-2">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>!</h1>
                        <p class="text-xl text-gray-200">Manage your tournaments and track your progress</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="tournaments.php" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300">
                            <i class="fas fa-plus mr-2"></i>Find Tournaments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 dark:bg-blue-900/20 rounded-lg">
                                <i class="fas fa-trophy text-blue-600 dark:text-blue-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Total Registrations</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $user_stats['total_registrations'] ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 dark:bg-green-900/20 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Approved</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $user_stats['approved_registrations'] ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 dark:bg-purple-900/20 rounded-lg">
                                <i class="fas fa-flag-checkered text-purple-600 dark:text-purple-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Completed</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $user_stats['completed_tournaments'] ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg">
                                <i class="fas fa-dollar-sign text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Total Spent</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= formatCurrency($user_stats['total_spent']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Upcoming Tournaments -->
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Upcoming Tournaments</h2>
                                <a href="my-tournaments.php" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 font-semibold">
                                    View All
                                </a>
                            </div>

                            <?php if (empty($upcoming_tournaments)): ?>
                            <div class="text-center py-8">
                                <i class="fas fa-calendar text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No upcoming tournaments</h3>
                                <p class="text-gray-600 dark:text-gray-300 mb-4">You're not registered for any upcoming tournaments.</p>
                                <a href="tournaments.php" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                    Browse Tournaments
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach($upcoming_tournaments as $tournament): ?>
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-shadow duration-300">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900 dark:text-white mb-1"><?= htmlspecialchars($tournament['title']) ?></h3>
                                            <div class="flex items-center space-x-4 text-sm text-gray-600 dark:text-gray-300">
                                                <span><i class="fas fa-gamepad mr-1"></i><?= htmlspecialchars($tournament['game_name']) ?></span>
                                                <span><i class="fas fa-calendar mr-1"></i><?= formatDate($tournament['start_date'], 'M d, Y') ?></span>
                                                <span><i class="fas fa-trophy mr-1"></i><?= formatCurrency($tournament['prize_pool']) ?></span>
                                            </div>
                                        </div>
                                        <a href="tournament-detail.php?id=<?= $tournament['id'] ?>" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 font-semibold">
                                            View →
                                        </a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Recent Activity</h2>
                            
                            <?php if (empty($recent_activity)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-history text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                                <p class="text-gray-600 dark:text-gray-300">No recent activity</p>
                            </div>
                            <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach($recent_activity as $activity): ?>
                                <div class="flex items-start space-x-3">
                                    <div class="w-2 h-2 bg-primary-500 rounded-full mt-2"></div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-900 dark:text-white"><?= htmlspecialchars($activity['action']) ?></p>
                                        <?php if ($activity['details']): ?>
                                        <p class="text-xs text-gray-600 dark:text-gray-300"><?= htmlspecialchars($activity['details']) ?></p>
                                        <?php endif; ?>
                                        <p class="text-xs text-gray-500 dark:text-gray-400"><?= formatDate($activity['created_at'], 'M d, H:i') ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-8">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Quick Actions</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <a href="tournaments.php" class="flex items-center p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg hover:bg-primary-100 dark:hover:bg-primary-900/30 transition-colors duration-300">
                                <i class="fas fa-search text-primary-600 dark:text-primary-400 text-2xl mr-4"></i>
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">Find Tournaments</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Browse available tournaments</p>
                                </div>
                            </a>

                            <a href="my-tournaments.php" class="flex items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition-colors duration-300">
                                <i class="fas fa-trophy text-green-600 dark:text-green-400 text-2xl mr-4"></i>
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">My Tournaments</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">View your registrations</p>
                                </div>
                            </a>

                            <a href="profile.php" class="flex items-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition-colors duration-300">
                                <i class="fas fa-user text-purple-600 dark:text-purple-400 text-2xl mr-4"></i>
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">Edit Profile</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Update your information</p>
                                </div>
                            </a>

                            <a href="leaderboard.php" class="flex items-center p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg hover:bg-yellow-100 dark:hover:bg-yellow-900/30 transition-colors duration-300">
                                <i class="fas fa-medal text-yellow-600 dark:text-yellow-400 text-2xl mr-4"></i>
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">Leaderboard</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Check rankings</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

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
