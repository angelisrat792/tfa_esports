<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create_schedule') {
        $tournamentId = $_POST['tournament_id'] ?? '';
        $phases = $_POST['phases'] ?? [];
        
        if ($tournamentId && !empty($phases)) {
            $success = createTournamentSchedule($pdo, $tournamentId, $phases) ? 
                'Tournament schedule created successfully!' : 
                'Failed to create tournament schedule.';
        } else {
            $error = 'Please fill in all required fields.';
        }
    }
    
    if ($action === 'create_matches') {
        $tournamentId = $_POST['tournament_id'] ?? '';
        $format = $_POST['format'] ?? 'single_elimination';
        
        if ($tournamentId) {
            // Get registered participants
            $stmt = $pdo->prepare("
                SELECT r.user_id, u.name 
                FROM registrations r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.tournament_id = ? AND r.status = 'approved'
            ");
            $stmt->execute([$tournamentId]);
            $participants = $stmt->fetchAll();
            
            if (!empty($participants)) {
                $success = createTournamentMatches($pdo, $tournamentId, $participants, $format) ? 
                    'Tournament matches created successfully!' : 
                    'Failed to create tournament matches.';
            } else {
                $error = 'No approved participants found for this tournament.';
            }
        } else {
            $error = 'Please select a tournament.';
        }
    }
    
    if ($action === 'update_match') {
        $matchId = $_POST['match_id'] ?? '';
        $team1Score = $_POST['team1_score'] ?? '';
        $team2Score = $_POST['team2_score'] ?? '';
        $winnerId = $_POST['winner_id'] ?? '';
        
        if ($matchId && $team1Score !== '' && $team2Score !== '') {
            $success = updateMatchResult($pdo, $matchId, $team1Score, $team2Score, $winnerId ?: null) ? 
                'Match result updated successfully!' : 
                'Failed to update match result.';
        } else {
            $error = 'Please fill in all required fields.';
        }
    }
}

// Get tournaments
$stmt = $pdo->query("
    SELECT t.*, g.name as game_name, 
           COUNT(r.id) as registered_count
    FROM tournaments t
    JOIN games g ON t.game_id = g.id
    LEFT JOIN registrations r ON t.id = r.tournament_id AND r.status = 'approved'
    GROUP BY t.id
    ORDER BY t.start_date DESC
");
$tournaments = $stmt->fetchAll();

// Get tournament matches for selected tournament
$selectedTournamentId = $_GET['tournament_id'] ?? '';
$matches = [];
if ($selectedTournamentId) {
    $matches = getTournamentMatches($pdo, $selectedTournamentId);
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Management - Admin Panel</title>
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
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen">
    <!-- Admin Layout -->
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white dark:bg-gray-800 shadow-lg min-h-screen">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-8">Admin Panel</h2>
                <nav class="space-y-2">
                    <a href="dashboard.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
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
                    <a href="schedule-management.php" class="flex items-center px-4 py-2 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900 rounded-lg">
                        <i class="fas fa-calendar-alt mr-3"></i>Schedule Management
                    </a>
                    <a href="settings.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-cog mr-3"></i>Settings
                    </a>
                    <a href="../logout.php" class="flex items-center px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg" onclick="return confirm('Are you sure you want to logout?')">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Schedule Management</h1>
                        <p class="text-gray-600 dark:text-gray-300">Manage tournament schedules and matches</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Welcome back,</p>
                        <p class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo ucfirst($_SESSION['user_role'] ?? 'admin'); ?></p>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto">
                <!-- Messages -->
                <?php if ($success): ?>
                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?= htmlspecialchars($success) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Create Schedule Form -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Create Tournament Schedule</h2>
                    
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="create_schedule">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tournament</label>
                            <select name="tournament_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Select Tournament</option>
                                <?php foreach ($tournaments as $tournament): ?>
                                <option value="<?= $tournament['id'] ?>"><?= htmlspecialchars($tournament['title']) ?> (<?= htmlspecialchars($tournament['game_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div id="phases-container">
                            <div class="phase-item border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-4">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phase</label>
                                        <select name="phases[0][phase]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                            <option value="registration">Registration</option>
                                            <option value="qualifiers">Qualifiers</option>
                                            <option value="group_stage">Group Stage</option>
                                            <option value="knockout">Knockout</option>
                                            <option value="finals">Finals</option>
                                            <option value="completed">Completed</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phase Name</label>
                                        <input type="text" name="phases[0][phase_name]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date</label>
                                        <input type="datetime-local" name="phases[0][start_date]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date</label>
                                        <input type="datetime-local" name="phases[0][end_date]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                                        <input type="text" name="phases[0][description]" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                    </div>
                                    <div class="flex items-end">
                                        <button type="button" onclick="removePhase(this)" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <button type="button" onclick="addPhase()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                                <i class="fas fa-plus mr-2"></i>Add Phase
                            </button>
                            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                                <i class="fas fa-save mr-2"></i>Create Schedule
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Create Matches Form -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Create Tournament Matches</h2>
                    
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="create_matches">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tournament</label>
                            <select name="tournament_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Select Tournament</option>
                                <?php foreach ($tournaments as $tournament): ?>
                                <option value="<?= $tournament['id'] ?>"><?= htmlspecialchars($tournament['title']) ?> (<?= $tournament['registered_count'] ?> participants)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tournament Format</label>
                            <select name="format" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="single_elimination">Single Elimination</option>
                                <option value="double_elimination">Double Elimination</option>
                                <option value="round_robin">Round Robin</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                            <i class="fas fa-trophy mr-2"></i>Create Matches
                        </button>
                    </form>
                </div>

                <!-- View Matches -->
                <?php if ($selectedTournamentId): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Tournament Matches</h2>
                    
                    <?php if (empty($matches)): ?>
                    <p class="text-gray-500 dark:text-gray-400">No matches found for this tournament.</p>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($matches as $match): ?>
                        <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Round <?= $match['round_number'] ?> - Match <?= $match['match_number'] ?>
                                </h3>
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    <?= $match['status'] === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 
                                        ($match['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                        'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-300') ?>">
                                    <?= ucfirst($match['status']) ?>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Player 1</label>
                                    <p class="text-gray-900 dark:text-white"><?= $match['player1_name'] ?: 'TBD' ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Player 2</label>
                                    <p class="text-gray-900 dark:text-white"><?= $match['player2_name'] ?: 'TBD' ?></p>
                                </div>
                            </div>
                            
                            <?php if ($match['status'] === 'completed'): ?>
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Score</label>
                                    <p class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                        <?= $match['team1_score'] ?> - <?= $match['team2_score'] ?>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Winner</label>
                                    <p class="text-green-600 dark:text-green-400 font-semibold">
                                        <?= $match['winner_name'] ?: 'TBD' ?>
                                    </p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        let phaseCount = 1;
        
        function addPhase() {
            const container = document.getElementById('phases-container');
            const newPhase = document.createElement('div');
            newPhase.className = 'phase-item border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-4';
            newPhase.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phase</label>
                        <select name="phases[${phaseCount}][phase]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="registration">Registration</option>
                            <option value="qualifiers">Qualifiers</option>
                            <option value="group_stage">Group Stage</option>
                            <option value="knockout">Knockout</option>
                            <option value="finals">Finals</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phase Name</label>
                        <input type="text" name="phases[${phaseCount}][phase_name]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date</label>
                        <input type="datetime-local" name="phases[${phaseCount}][start_date]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date</label>
                        <input type="datetime-local" name="phases[${phaseCount}][end_date]" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <input type="text" name="phases[${phaseCount}][description]" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div class="flex items-end">
                        <button type="button" onclick="removePhase(this)" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(newPhase);
            phaseCount++;
        }
        
        function removePhase(button) {
            button.closest('.phase-item').remove();
        }
    </script>
</body>
</html>
