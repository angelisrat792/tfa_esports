<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get leaderboard data
$game_filter = $_GET['game'] ?? '';
$time_filter = $_GET['time'] ?? 'all';

$where_conditions = [];
$params = [];

if ($game_filter) {
    $where_conditions[] = "t.game_id = ?";
    $params[] = $game_filter;
}

if ($time_filter === 'month') {
    $where_conditions[] = "r.created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
} elseif ($time_filter === 'year') {
    $where_conditions[] = "r.created_at >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$leaderboard_stmt = $pdo->prepare("
    SELECT u.id, u.name, u.profile_picture,
           COALESCE(SUM(CASE WHEN res.winner = 1 THEN 1 ELSE 0 END), 0) as wins,
           COALESCE(SUM(CASE WHEN res.winner = 0 THEN 1 ELSE 0 END), 0) as losses,
           CASE 
               WHEN (COALESCE(SUM(CASE WHEN res.winner = 1 THEN 1 ELSE 0 END), 0) + 
                     COALESCE(SUM(CASE WHEN res.winner = 0 THEN 1 ELSE 0 END), 0)) > 0 
               THEN ROUND((COALESCE(SUM(CASE WHEN res.winner = 1 THEN 1 ELSE 0 END), 0) * 100.0) / 
                          (COALESCE(SUM(CASE WHEN res.winner = 1 THEN 1 ELSE 0 END), 0) + 
                           COALESCE(SUM(CASE WHEN res.winner = 0 THEN 1 ELSE 0 END), 0)), 1)
               ELSE 0 
           END as win_rate,
           COUNT(DISTINCT r.tournament_id) as tournaments_played,
           COALESCE(SUM(t.prize_pool * CASE WHEN res.winner = 1 THEN 1 ELSE 0 END), 0) as total_earnings
    FROM users u
    LEFT JOIN registrations r ON u.id = r.user_id AND r.status = 'approved'
    LEFT JOIN tournaments t ON r.tournament_id = t.id
    LEFT JOIN results res ON r.id = res.registration_id
    $where_clause
    GROUP BY u.id, u.name, u.profile_picture
    HAVING (wins + losses) > 0
    ORDER BY wins DESC, win_rate DESC, total_earnings DESC
    LIMIT 100
");
$leaderboard_stmt->execute($params);
$leaderboard = $leaderboard_stmt->fetchAll();

// Get games for filter
$games_stmt = $pdo->query("SELECT * FROM games WHERE status = 'active' ORDER BY name");
$games = $games_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - Esports Hub</title>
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
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Leaderboard</h1>
                <p class="text-xl text-gray-200 mb-8">See who's dominating the competitive scene</p>
                
                <!-- Filters -->
                <form method="GET" class="max-w-2xl mx-auto">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <select name="game" class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="">All Games</option>
                            <?php foreach($games as $game): ?>
                            <option value="<?= $game['id'] ?>" <?= $game_filter == $game['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($game['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="time" class="px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="all" <?= $time_filter === 'all' ? 'selected' : '' ?>>All Time</option>
                            <option value="month" <?= $time_filter === 'month' ? 'selected' : '' ?>>This Month</option>
                            <option value="year" <?= $time_filter === 'year' ? 'selected' : '' ?>>This Year</option>
                        </select>
                        
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition-colors duration-300">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Leaderboard Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <?php if (empty($leaderboard)): ?>
                <div class="text-center py-12">
                    <i class="fas fa-trophy text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No players found</h3>
                    <p class="text-gray-600 dark:text-gray-300">No players match your current filter criteria.</p>
                </div>
                <?php else: ?>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Top Players</h2>
                        <p class="text-gray-600 dark:text-gray-300">Ranked by wins, win rate, and total earnings</p>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-600">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Rank</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Player</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Wins</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Losses</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Win Rate</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tournaments</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Earnings</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                <?php foreach($leaderboard as $index => $player): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <?php if ($index < 3): ?>
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-sm
                                                    <?= $index === 0 ? 'bg-yellow-500' : ($index === 1 ? 'bg-gray-400' : 'bg-orange-500') ?>">
                                                    <?= $index + 1 ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-lg font-bold text-gray-900 dark:text-white">#<?= $index + 1 ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-12 w-12 rounded-full bg-primary-500 flex items-center justify-center text-white font-bold text-lg">
                                                <?= strtoupper(substr($player['name'], 0, 1)) ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($player['name']) ?></div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">Player</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white font-semibold">
                                        <?= $player['wins'] ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?= $player['losses'] ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="text-sm font-semibold text-gray-900 dark:text-white"><?= $player['win_rate'] ?>%</span>
                                            <div class="ml-2 w-16 bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                                <div class="bg-primary-600 h-2 rounded-full" style="width: <?= $player['win_rate'] ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?= $player['tournaments_played'] ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600 dark:text-green-400">
                                        <?= formatCurrency($player['total_earnings']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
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
