<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get filter parameters
$game_filter = $_GET['game'] ?? '';
$type_filter = $_GET['type'] ?? '';
$status_filter = $_GET['status'] ?? 'upcoming';
$search = $_GET['search'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 12;

// Build query
$where_conditions = [];
$params = [];

if ($game_filter) {
    $where_conditions[] = "t.game_id = ?";
    $params[] = $game_filter;
}

if ($type_filter) {
    $where_conditions[] = "t.tournament_type = ?";
    $params[] = $type_filter;
}

if ($status_filter) {
    $where_conditions[] = "t.status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_conditions[] = "(t.title LIKE ? OR t.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total count
$count_sql = "
    SELECT COUNT(*) as total 
    FROM tournaments t 
    LEFT JOIN games g ON t.game_id = g.id 
    $where_clause
";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total = $stmt->fetch()['total'];

// Get tournaments
$offset = ($page - 1) * $per_page;
$sql = "
    SELECT t.*, g.name as game_name, g.image as game_image,
           COUNT(r.id) as registered_count
    FROM tournaments t 
    LEFT JOIN games g ON t.game_id = g.id 
    LEFT JOIN registrations r ON t.id = r.tournament_id AND r.status = 'approved'
    $where_clause
    GROUP BY t.id
    ORDER BY t.featured DESC, t.start_date ASC
    LIMIT $per_page OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tournaments = $stmt->fetchAll();

// Get games for filter
$games_stmt = $pdo->query("SELECT * FROM games WHERE status = 'active' ORDER BY name");
$games = $games_stmt->fetchAll();

$total_pages = ceil($total / $per_page);
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournaments - Esports Hub</title>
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
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Tournaments</h1>
                <p class="text-xl text-gray-200 mb-8">Discover and join the best gaming tournaments</p>
                
                <!-- Search Bar -->
                <form method="GET" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Search tournaments..." 
                               value="<?= htmlspecialchars($search) ?>"
                               class="w-full px-6 py-4 pl-14 pr-4 rounded-lg text-gray-900 text-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                        <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-primary-700 hover:bg-primary-800 text-white px-6 py-2 rounded-lg transition-colors duration-300">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Filters and Results -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:w-1/4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-24">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Filters</h3>
                        
                        <form method="GET" class="space-y-6">
                            <!-- Game Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Game</label>
                                <select name="game" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                    <option value="">All Games</option>
                                    <?php foreach($games as $game): ?>
                                    <option value="<?= $game['id'] ?>" <?= $game_filter == $game['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($game['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Type Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                                <select name="type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                    <option value="">All Types</option>
                                    <option value="solo" <?= $type_filter == 'solo' ? 'selected' : '' ?>>Solo</option>
                                    <option value="team" <?= $type_filter == 'team' ? 'selected' : '' ?>>Team</option>
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                    <option value="upcoming" <?= $status_filter == 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                    <option value="ongoing" <?= $status_filter == 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
                                    <option value="completed" <?= $status_filter == 'completed' ? 'selected' : '' ?>>Completed</option>
                                </select>
                            </div>

                            <!-- Hidden fields to preserve search -->
                            <?php if($search): ?>
                            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                            <?php endif; ?>

                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                Apply Filters
                            </button>
                            
                            <a href="tournaments.php" class="block w-full text-center text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 py-2">
                                Clear Filters
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Results -->
                <div class="lg:w-3/4">
                    <!-- Results Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                <?= $total ?> Tournament<?= $total != 1 ? 's' : '' ?> Found
                            </h2>
                            <p class="text-gray-600 dark:text-gray-300">
                                Showing <?= (($page - 1) * $per_page) + 1 ?>-<?= min($page * $per_page, $total) ?> of <?= $total ?>
                            </p>
                        </div>
                        
                        <!-- Sort Options -->
                        <div class="flex items-center space-x-2">
                            <label class="text-sm text-gray-700 dark:text-gray-300">Sort by:</label>
                            <select class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option>Start Date</option>
                                <option>Prize Pool</option>
                                <option>Participants</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tournaments Grid -->
                    <?php if (empty($tournaments)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-search text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No tournaments found</h3>
                        <p class="text-gray-600 dark:text-gray-300">Try adjusting your filters or search terms</p>
                    </div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <?php foreach($tournaments as $tournament): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                            <!-- Tournament Image -->
                            <div class="h-48 bg-gradient-to-r from-primary-500 to-primary-700 relative">
                                <?php if($tournament['banner_image']): ?>
                                <img src="<?= htmlspecialchars($tournament['banner_image']) ?>" alt="<?= htmlspecialchars($tournament['title']) ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                                
                                <!-- Featured Badge -->
                                <?php if($tournament['featured']): ?>
                                <div class="absolute top-4 left-4">
                                    <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-bold">
                                        <i class="fas fa-star mr-1"></i>Featured
                                    </span>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Game Badge -->
                                <div class="absolute top-4 right-4">
                                    <span class="bg-white bg-opacity-90 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                                        <?= htmlspecialchars($tournament['game_name']) ?>
                                    </span>
                                </div>
                                
                                <!-- Status Badge -->
                                <div class="absolute bottom-4 left-4">
                                    <?php
                                    $status_colors = [
                                        'upcoming' => 'bg-green-500',
                                        'ongoing' => 'bg-blue-500',
                                        'completed' => 'bg-gray-500',
                                        'cancelled' => 'bg-red-500'
                                    ];
                                    $status_text = ucfirst($tournament['status']);
                                    ?>
                                    <span class="<?= $status_colors[$tournament['status']] ?> text-white px-3 py-1 rounded-full text-sm font-bold">
                                        <?= $status_text ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Tournament Info -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                    <?= htmlspecialchars($tournament['title']) ?>
                                </h3>
                                
                                <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                                    <?= htmlspecialchars($tournament['description']) ?>
                                </p>
                                
                                <!-- Tournament Details -->
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-calendar mr-2"></i>
                                        <?= formatDate($tournament['start_date'], 'M d, Y') ?>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-trophy mr-2"></i>
                                        Prize: <?= formatCurrency($tournament['prize_pool']) ?>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-users mr-2"></i>
                                        <?= $tournament['registered_count'] ?> registered
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-gamepad mr-2"></i>
                                        <?= ucfirst($tournament['tournament_type']) ?>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex space-x-2">
                                    <a href="tournament-detail.php?id=<?= $tournament['id'] ?>" 
                                       class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300 text-center">
                                        View Details
                                    </a>
                                    <?php if($tournament['status'] == 'upcoming'): ?>
                                    <a href="tournament-detail.php?id=<?= $tournament['id'] ?>&register=1" 
                                       class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300 text-center">
                                        Register
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                    <div class="mt-8 flex justify-center">
                        <nav class="flex space-x-2">
                            <?php if($page > 1): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" 
                               class="px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php for($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" 
                               class="px-3 py-2 <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' ?> rounded-lg">
                                <?= $i ?>
                            </a>
                            <?php endfor; ?>
                            
                            <?php if($page < $total_pages): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" 
                               class="px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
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
