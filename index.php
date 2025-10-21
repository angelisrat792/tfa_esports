<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get featured tournaments for homepage
$featured_tournaments = getFeaturedTournaments($pdo);
$upcoming_tournaments = getUpcomingTournaments($pdo, 6);
$leaderboard_data = getLeaderboardData($pdo, 10);
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esports Hub - Premier Tournament Management Platform</title>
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

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 text-white py-20">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in">
                    Welcome to <span class="text-yellow-400">Esports Hub</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-200">
                    The ultimate platform for competitive gaming tournaments. Join thousands of players in epic battles!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="tournaments.php" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-4 px-8 rounded-lg text-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-trophy mr-2"></i>Join Tournament
                    </a>
                    <a href="tournaments.php" class="border-2 border-white text-white hover:bg-white hover:text-primary-700 font-bold py-4 px-8 rounded-lg text-lg transition-all duration-300">
                        <i class="fas fa-search mr-2"></i>Explore Tournaments
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Tournaments -->
    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">
                Featured Tournaments
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($featured_tournaments as $tournament): ?>
                <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-r from-primary-500 to-primary-700 relative">
                        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-bold">
                                <?= htmlspecialchars($tournament['game_name']) ?>
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-xl font-bold"><?= htmlspecialchars($tournament['title']) ?></h3>
                            <p class="text-gray-200">Prize Pool: $<?= number_format($tournament['prize_pool']) ?></p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-gray-600 dark:text-gray-300">
                                <i class="fas fa-calendar mr-1"></i>
                                <?= date('M d, Y', strtotime($tournament['start_date'])) ?>
                            </span>
                            <span class="text-sm text-gray-600 dark:text-gray-300">
                                <i class="fas fa-users mr-1"></i>
                                <?= $tournament['registered_count'] ?> registered
                            </span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                            <?= htmlspecialchars($tournament['description']) ?>
                        </p>
                        <a href="tournament-detail.php?id=<?= $tournament['id'] ?>" 
                           class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300 text-center block">
                            View Details
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Upcoming Tournaments -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                    Upcoming Tournaments
                </h2>
                <a href="tournaments.php" class="text-primary-600 hover:text-primary-700 font-semibold">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($upcoming_tournaments as $tournament): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($tournament['title']) ?></h3>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                            <?= htmlspecialchars($tournament['game_name']) ?>
                        </span>
                    </div>
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                            <i class="fas fa-calendar mr-2"></i>
                            <?= date('M d, Y', strtotime($tournament['start_date'])) ?>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                            <i class="fas fa-trophy mr-2"></i>
                            Prize: $<?= number_format($tournament['prize_pool']) ?>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                            <i class="fas fa-users mr-2"></i>
                            <?= $tournament['registered_count'] ?> registered
                        </div>
                    </div>
                    <a href="tournament-detail.php?id=<?= $tournament['id'] ?>" 
                       class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300 text-center block">
                        Register Now
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Leaderboard Highlights -->
    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">
                Top Players
            </h2>
            <div class="max-w-4xl mx-auto">
                <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-600">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Rank</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Player</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Wins</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Losses</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Win Rate</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                <?php foreach($leaderboard_data as $index => $player): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-lg font-bold text-gray-900 dark:text-white">
                                            #<?= $index + 1 ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-primary-500 flex items-center justify-center text-white font-bold">
                                                <?= strtoupper(substr($player['name'], 0, 1)) ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($player['name']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= $player['wins'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= $player['losses'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= $player['win_rate'] ?>%</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white">
                Frequently Asked Questions
            </h2>
            <div class="max-w-3xl mx-auto">
                <div class="space-y-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                        <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(this)">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How do I register for a tournament?</h3>
                                <i class="fas fa-chevron-down transform transition-transform duration-300"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-6 hidden">
                            <p class="text-gray-600 dark:text-gray-300">Simply browse our tournaments, click on one that interests you, and hit the "Register Now" button. You can register as an individual player or create/join a team.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                        <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(this)">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Are there entry fees for tournaments?</h3>
                                <i class="fas fa-chevron-down transform transition-transform duration-300"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-6 hidden">
                            <p class="text-gray-600 dark:text-gray-300">Some tournaments are free to enter, while others may have entry fees. The fee amount and payment method will be clearly displayed on each tournament page.</p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                        <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFAQ(this)">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How do I create or join a team?</h3>
                                <i class="fas fa-chevron-down transform transition-transform duration-300"></i>
                            </div>
                        </button>
                        <div class="px-6 pb-6 hidden">
                            <p class="text-gray-600 dark:text-gray-300">When registering for team tournaments, you can either create a new team or search for existing teams to join. Team creation and management tools are available in your dashboard.</p>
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

        // FAQ toggle
        function toggleFAQ(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('i');
            
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
