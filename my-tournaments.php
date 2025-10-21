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

// Filter by status if provided
$status_filter = $_GET['status'] ?? '';
if ($status_filter) {
    $user_tournaments = array_filter($user_tournaments, function($tournament) use ($status_filter) {
        return $tournament['status'] === $status_filter;
    });
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tournaments - Esports Hub</title>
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

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-3xl md:text-4xl font-bold mb-2">My Tournaments</h1>
                <p class="text-xl text-gray-200">Track your tournament registrations and progress</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <!-- Filter Tabs -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
                    <div class="flex flex-wrap gap-2">
                        <a href="my-tournaments.php" class="px-4 py-2 rounded-lg <?= !$status_filter ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?> transition-colors duration-300">
                            All Tournaments
                        </a>
                        <a href="my-tournaments.php?status=upcoming" class="px-4 py-2 rounded-lg <?= $status_filter === 'upcoming' ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?> transition-colors duration-300">
                            Upcoming
                        </a>
                        <a href="my-tournaments.php?status=ongoing" class="px-4 py-2 rounded-lg <?= $status_filter === 'ongoing' ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?> transition-colors duration-300">
                            Ongoing
                        </a>
                        <a href="my-tournaments.php?status=completed" class="px-4 py-2 rounded-lg <?= $status_filter === 'completed' ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?> transition-colors duration-300">
                            Completed
                        </a>
                    </div>
                </div>

                <!-- Tournaments List -->
                <?php if (empty($user_tournaments)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-trophy text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No tournaments found</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">
                        <?= $status_filter ? "No {$status_filter} tournaments found." : "You haven't registered for any tournaments yet." ?>
                    </p>
                    <a href="tournaments.php" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300">
                        <i class="fas fa-search mr-2"></i>Browse Tournaments
                    </a>
                </div>
                <?php else: ?>
                <div class="space-y-6">
                    <?php foreach($user_tournaments as $tournament): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                <!-- Tournament Info -->
                                <div class="flex-1 mb-4 lg:mb-0">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2"><?= htmlspecialchars($tournament['title']) ?></h3>
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 dark:text-gray-300">
                                                <span><i class="fas fa-gamepad mr-1"></i><?= htmlspecialchars($tournament['game_name']) ?></span>
                                                <span><i class="fas fa-calendar mr-1"></i><?= formatDate($tournament['start_date'], 'M d, Y') ?></span>
                                                <span><i class="fas fa-trophy mr-1"></i><?= formatCurrency($tournament['prize_pool']) ?></span>
                                                <span><i class="fas fa-users mr-1"></i><?= ucfirst($tournament['tournament_type']) ?></span>
                                            </div>
                                        </div>
                                        
                                        <!-- Status Badges -->
                                        <div class="flex flex-col items-end space-y-2">
                                            <span class="px-3 py-1 text-xs rounded-full <?= 
                                                $tournament['status'] === 'upcoming' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 
                                                ($tournament['status'] === 'ongoing' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300' : 
                                                'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300')
                                            ?>">
                                                <?= ucfirst($tournament['status']) ?>
                                            </span>
                                            <span class="px-3 py-1 text-xs rounded-full <?= 
                                                ($tournament['registration_status'] ?? 'pending') === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 
                                                (($tournament['registration_status'] ?? 'pending') === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300' : 
                                                'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300')
                                            ?>">
                                                <?= ucfirst($tournament['registration_status'] ?? 'pending') ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2"><?= htmlspecialchars($tournament['description']) ?></p>
                                    
                                    <!-- Registration Details -->
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Registration Details</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                            <div>
                                                <span class="text-gray-600 dark:text-gray-300">Registration Date:</span>
                                                <span class="font-medium text-gray-900 dark:text-white ml-2"><?= formatDate($tournament['registration_date'], 'M d, Y H:i') ?></span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600 dark:text-gray-300">Entry Fee:</span>
                                                <span class="font-medium text-gray-900 dark:text-white ml-2"><?= $tournament['entry_fee'] > 0 ? formatCurrency($tournament['entry_fee']) : 'Free' ?></span>
                                            </div>
                                            <div>
                                                <span class="text-gray-600 dark:text-gray-300">Registration Type:</span>
                                                <span class="font-medium text-gray-900 dark:text-white ml-2"><?= ucfirst($tournament['registration_type'] ?? 'solo') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex flex-col space-y-2 lg:ml-6">
                                    <a href="tournament-detail.php?id=<?= $tournament['id'] ?>" 
                                       class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300 text-center">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </a>
                                    
                                    <?php if ($tournament['status'] === 'upcoming' && ($tournament['registration_status'] ?? 'pending') === 'approved'): ?>
                                    <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                        <i class="fas fa-calendar mr-2"></i>View Schedule
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($tournament['status'] === 'completed'): ?>
                                    <button class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                        <i class="fas fa-medal mr-2"></i>View Results
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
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
