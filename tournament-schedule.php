<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get tournament ID
$tournamentId = $_GET['id'] ?? null;

if (!$tournamentId) {
    redirect('tournaments.php');
}

// Get tournament details
$stmt = $pdo->prepare("
    SELECT t.*, g.name as game_name, g.description as game_description
    FROM tournaments t
    JOIN games g ON t.game_id = g.id
    WHERE t.id = ?
");
$stmt->execute([$tournamentId]);
$tournament = $stmt->fetch();

if (!$tournament) {
    redirect('tournaments.php');
}

// Get tournament schedule
$schedule = getTournamentSchedule($pdo, $tournamentId);

// Get tournament matches
$matches = getTournamentMatches($pdo, $tournamentId);

// Get tournament bracket
$bracket = getTournamentBracket($pdo, $tournamentId);

// Get current phase
$currentPhase = null;
$now = new DateTime();
foreach ($schedule as $phase) {
    $startDate = new DateTime($phase['start_date']);
    $endDate = new DateTime($phase['end_date']);
    
    if ($now >= $startDate && $now <= $endDate) {
        $currentPhase = $phase;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament Schedule - <?= htmlspecialchars($tournament['title']) ?></title>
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

    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                            <?= htmlspecialchars($tournament['title']) ?>
                        </h1>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            <i class="fas fa-gamepad mr-2"></i>
                            <?= htmlspecialchars($tournament['game_name']) ?>
                        </p>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <span><i class="fas fa-calendar mr-1"></i> <?= formatDate($tournament['start_date']) ?></span>
                            <span><i class="fas fa-users mr-1"></i> <?= $tournament['max_participants'] ?> participants</span>
                            <span><i class="fas fa-trophy mr-1"></i> <?= formatCurrency($tournament['prize_pool']) ?> prize pool</span>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="tournament-detail.php?id=<?= $tournamentId ?>" 
                           class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Tournament
                        </a>
                    </div>
                </div>
            </div>

            <!-- Current Phase -->
            <?php if ($currentPhase): ?>
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 mb-8">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-play-circle text-blue-600 dark:text-blue-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                            Current Phase: <?= htmlspecialchars($currentPhase['phase_name']) ?>
                        </h3>
                        <p class="text-blue-700 dark:text-blue-300">
                            <?= htmlspecialchars($currentPhase['description'] ?? 'Tournament is currently in progress') ?>
                        </p>
                        <p class="text-sm text-blue-600 dark:text-blue-400 mt-1">
                            <?= formatDate($currentPhase['start_date']) ?> - <?= formatDate($currentPhase['end_date']) ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Schedule Tabs -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm mb-8">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                        <button onclick="showTab('schedule')" 
                                class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-primary-500 text-primary-600 dark:text-primary-400">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            Schedule
                        </button>
                        <button onclick="showTab('bracket')" 
                                class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                            <i class="fas fa-sitemap mr-2"></i>
                            Bracket
                        </button>
                        <button onclick="showTab('matches')" 
                                class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                            <i class="fas fa-trophy mr-2"></i>
                            Matches
                        </button>
                    </nav>
                </div>

                <!-- Schedule Tab -->
                <div id="schedule-tab" class="tab-content p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Tournament Schedule</h3>
                    
                    <?php if (empty($schedule)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">No schedule available for this tournament.</p>
                    </div>
                    <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach ($schedule as $phase): ?>
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    <?= htmlspecialchars($phase['phase_name']) ?>
                                </h4>
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    <?= $phase['phase'] === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 
                                        ($phase['phase'] === 'registration' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : 
                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $phase['phase'])) ?>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-play mr-2"></i>
                                    <span>Start: <?= formatDate($phase['start_date']) ?></span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-stop mr-2"></i>
                                    <span>End: <?= formatDate($phase['end_date']) ?></span>
                                </div>
                            </div>
                            
                            <?php if ($phase['description']): ?>
                            <p class="text-gray-600 dark:text-gray-400"><?= htmlspecialchars($phase['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Bracket Tab -->
                <div id="bracket-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Tournament Bracket</h3>
                    
                    <?php if (empty($bracket)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-sitemap text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">Bracket will be available once the tournament starts.</p>
                    </div>
                    <?php else: ?>
                    <div class="overflow-x-auto">
                        <div class="flex space-x-8 min-w-max">
                            <?php foreach ($bracket as $round => $roundMatches): ?>
                            <div class="flex-shrink-0">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 text-center">
                                    Round <?= $round ?>
                                </h4>
                                <div class="space-y-4">
                                    <?php foreach ($roundMatches as $match): ?>
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 min-w-[200px]">
                                        <div class="text-center mb-2">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                Match <?= $match['match_number'] ?>
                                            </span>
                                        </div>
                                        
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">
                                                    <?= $match['player1_name'] ?: 'TBD' ?>
                                                </span>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                                    <?= $match['team1_score'] ?? '-' ?>
                                                </span>
                                            </div>
                                            
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">
                                                    <?= $match['player2_name'] ?: 'TBD' ?>
                                                </span>
                                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                                    <?= $match['team2_score'] ?? '-' ?>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-2 text-center">
                                            <span class="text-xs px-2 py-1 rounded-full
                                                <?= $match['status'] === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 
                                                    ($match['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                                    'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-300') ?>">
                                                <?= ucfirst($match['status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Matches Tab -->
                <div id="matches-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">All Matches</h3>
                    
                    <?php if (empty($matches)): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-trophy text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">No matches scheduled yet.</p>
                    </div>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($matches as $match): ?>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Round <?= $match['round_number'] ?> - Match <?= $match['match_number'] ?>
                                </h4>
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    <?= $match['status'] === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 
                                        ($match['status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                        'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-300') ?>">
                                    <?= ucfirst($match['status']) ?>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="text-center">
                                    <h5 class="font-medium text-gray-900 dark:text-white mb-2">
                                        <?= $match['player1_name'] ?: 'TBD' ?>
                                    </h5>
                                    <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                        <?= $match['team1_score'] ?? '-' ?>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <h5 class="font-medium text-gray-900 dark:text-white mb-2">
                                        <?= $match['player2_name'] ?: 'TBD' ?>
                                    </h5>
                                    <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                        <?= $match['team2_score'] ?? '-' ?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($match['scheduled_time']): ?>
                            <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-clock mr-1"></i>
                                <?= formatDate($match['scheduled_time']) ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($match['winner_name']): ?>
                            <div class="mt-4 text-center">
                                <span class="text-sm font-medium text-green-600 dark:text-green-400">
                                    <i class="fas fa-trophy mr-1"></i>
                                    Winner: <?= htmlspecialchars($match['winner_name']) ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('border-primary-500', 'text-primary-600', 'dark:text-primary-400');
                button.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');
            
            // Add active class to clicked button
            event.target.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
            event.target.classList.add('border-primary-500', 'text-primary-600', 'dark:text-primary-400');
        }
    </script>
</body>
</html>
