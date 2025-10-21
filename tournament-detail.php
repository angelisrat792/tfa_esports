<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$tournament_id = (int)($_GET['id'] ?? 0);
$show_register = isset($_GET['register']);

if (!$tournament_id) {
    redirect('tournaments.php');
}

$tournament = getTournamentById($pdo, $tournament_id);

if (!$tournament) {
    redirect('tournaments.php');
}

// Check if user is registered
$is_registered = false;
if (isLoggedIn()) {
    $is_registered = isUserRegisteredForTournament($pdo, $_SESSION['user_id'], $tournament_id);
}

// Get related tournaments
$related_stmt = $pdo->prepare("
    SELECT t.*, g.name as game_name,
           COUNT(r.id) as registered_count
    FROM tournaments t 
    LEFT JOIN games g ON t.game_id = g.id 
    LEFT JOIN registrations r ON t.id = r.tournament_id AND r.status = 'approved'
    WHERE t.game_id = ? AND t.id != ? AND t.status = 'upcoming'
    GROUP BY t.id
    ORDER BY t.start_date ASC
    LIMIT 4
");
$related_stmt->execute([$tournament['game_id'], $tournament_id]);
$related_tournaments = $related_stmt->fetchAll();

// Get registered players/teams
$registrations_stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name, u.profile_picture, t.name as team_name
    FROM registrations r
    LEFT JOIN users u ON r.user_id = u.id
    LEFT JOIN teams t ON r.team_id = t.id
    WHERE r.tournament_id = ? AND r.status = 'approved'
    ORDER BY r.registration_date ASC
    LIMIT 20
");
$registrations_stmt->execute([$tournament_id]);
$registrations = $registrations_stmt->fetchAll();

$error = '';
$success = '';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && !$is_registered) {
    $registration_type = $_POST['registration_type'];
    $team_id = null;
    
    if ($registration_type === 'team') {
        $team_id = (int)($_POST['team_id'] ?? 0);
        if (!$team_id) {
            $error = 'Please select a team.';
        }
    }
    
    if (!$error) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO registrations (tournament_id, user_id, team_id, registration_type, status, amount_paid, registration_date) 
                VALUES (?, ?, ?, ?, 'pending', ?, NOW())
            ");
            $stmt->execute([$tournament_id, $_SESSION['user_id'], $team_id, $registration_type, $tournament['entry_fee']]);
            
            $success = 'Registration successful! You will be notified once approved.';
            $is_registered = true;
            
            logActivity($pdo, $_SESSION['user_id'], 'tournament_registration', "Registered for tournament: {$tournament['title']}");
            
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}

// Get user's teams for team registration
$user_teams = [];
if (isLoggedIn()) {
    $teams_stmt = $pdo->prepare("
        SELECT t.*, tm.role
        FROM teams t
        JOIN team_members tm ON t.id = tm.team_id
        WHERE tm.user_id = ? AND t.status = 'active'
        ORDER BY t.name
    ");
    $teams_stmt->execute([$_SESSION['user_id']]);
    $user_teams = $teams_stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tournament['title']) ?> - Esports Hub</title>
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

    <!-- Tournament Header -->
    <section class="relative text-white py-16" style="background: <?= $tournament['banner_image'] ? 'linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(' . htmlspecialchars($tournament['banner_image']) . ') center/cover' : 'linear-gradient(to right, #2563eb, #1e40af)' ?>">
        <?php if (!$tournament['banner_image']): ?>
        <div class="absolute inset-0 bg-black opacity-30"></div>
        <?php endif; ?>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="mb-6">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li><a href="index.php" class="hover:text-yellow-400">Home</a></li>
                        <li><i class="fas fa-chevron-right text-xs"></i></li>
                        <li><a href="tournaments.php" class="hover:text-yellow-400">Tournaments</a></li>
                        <li><i class="fas fa-chevron-right text-xs"></i></li>
                        <li class="text-yellow-400"><?= htmlspecialchars($tournament['title']) ?></li>
                    </ol>
                </nav>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2">
                        <h1 class="text-4xl md:text-5xl font-bold mb-4"><?= htmlspecialchars($tournament['title']) ?></h1>
                        <p class="text-xl text-gray-200 mb-6"><?= htmlspecialchars($tournament['description']) ?></p>
                        
                        <div class="flex flex-wrap gap-4 mb-6">
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-lg">
                                <i class="fas fa-gamepad mr-2"></i><?= htmlspecialchars($tournament['game_name']) ?>
                            </span>
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-lg">
                                <i class="fas fa-users mr-2"></i><?= ucfirst($tournament['tournament_type']) ?>
                            </span>
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-lg">
                                <i class="fas fa-calendar mr-2"></i><?= formatDate($tournament['start_date'], 'M d, Y') ?>
                            </span>
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-lg">
                                <i class="fas fa-trophy mr-2"></i><?= formatCurrency($tournament['prize_pool']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-1">
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6">
                            <h3 class="text-xl font-bold mb-4">Tournament Info</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-200">Entry Fee:</span>
                                    <span class="font-bold"><?= $tournament['entry_fee'] > 0 ? formatCurrency($tournament['entry_fee']) : 'Free' ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-200">Participants:</span>
                                    <span class="font-bold"><?= $tournament['registered_count'] ?><?= $tournament['max_participants'] ? " / {$tournament['max_participants']}" : '' ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-200">Registration Deadline:</span>
                                    <span class="font-bold"><?= formatDate($tournament['registration_deadline'], 'M d, Y') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-200">Status:</span>
                                    <span class="font-bold capitalize"><?= $tournament['status'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Registration Section -->
                        <?php if ($tournament['status'] === 'upcoming'): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Registration</h2>
                            
                            <?php if ($error): ?>
                                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        <?= htmlspecialchars($error) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($success): ?>
                                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <?= htmlspecialchars($success) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($is_registered): ?>
                                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 px-4 py-3 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        You are registered for this tournament!
                                    </div>
                                </div>
                            <?php elseif (isLoggedIn()): ?>
                                <form method="POST" class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Registration Type</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center">
                                                <input type="radio" name="registration_type" value="solo" class="mr-3" <?= $tournament['tournament_type'] === 'solo' ? 'checked' : '' ?>>
                                                <span class="text-gray-700 dark:text-gray-300">Solo Registration</span>
                                            </label>
                                            <?php if ($tournament['tournament_type'] === 'team'): ?>
                                            <label class="flex items-center">
                                                <input type="radio" name="registration_type" value="team" class="mr-3" <?= $tournament['tournament_type'] === 'team' ? 'checked' : '' ?>>
                                                <span class="text-gray-700 dark:text-gray-300">Team Registration</span>
                                            </label>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if ($tournament['tournament_type'] === 'team'): ?>
                                    <div id="team-selection" class="hidden">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Team</label>
                                        <select name="team_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                            <option value="">Select a team</option>
                                            <?php foreach($user_teams as $team): ?>
                                            <option value="<?= $team['id'] ?>"><?= htmlspecialchars($team['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($tournament['entry_fee'] > 0): ?>
                                    <a href="checkout.php?tournament_id=<?= $tournament_id ?>" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-4 rounded-lg transition-colors duration-300 text-center block">
                                        <i class="fas fa-credit-card mr-2"></i>
                                        Pay & Register - <?= formatCurrency($tournament['entry_fee']) ?>
                                    </a>
                                    <?php else: ?>
                                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-4 rounded-lg transition-colors duration-300">
                                        <i class="fas fa-user-plus mr-2"></i>
                                        Register Now (Free)
                                    </button>
                                    <?php endif; ?>
                                </form>
                            <?php else: ?>
                                <div class="text-center">
                                    <p class="text-gray-600 dark:text-gray-300 mb-4">Please log in to register for this tournament.</p>
                                    <a href="login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300">
                                        Login to Register
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Rules Section -->
                        <?php if ($tournament['rules']): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Tournament Rules</h2>
                            <div class="prose dark:prose-invert max-w-none">
                                <?= nl2br(htmlspecialchars($tournament['rules'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Schedule Section -->
                        <?php if ($tournament['schedule']): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Schedule</h2>
                            <div class="prose dark:prose-invert max-w-none">
                                <?= nl2br(htmlspecialchars($tournament['schedule'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Registered Players -->
                        <?php if (!empty($registrations)): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Registered Participants</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach($registrations as $registration): ?>
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($registration['user_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($registration['user_name']) ?></div>
                                        <?php if ($registration['team_name']): ?>
                                        <div class="text-sm text-gray-600 dark:text-gray-300">Team: <?= htmlspecialchars($registration['team_name']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- Related Tournaments -->
                        <?php if (!empty($related_tournaments)): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Related Tournaments</h3>
                            <div class="space-y-4">
                                <?php foreach($related_tournaments as $related): ?>
                                <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-shadow duration-300">
                                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2"><?= htmlspecialchars($related['title']) ?></h4>
                                    <div class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                        <div><?= htmlspecialchars($related['game_name']) ?></div>
                                        <div><?= formatDate($related['start_date'], 'M d, Y') ?></div>
                                        <div><?= formatCurrency($related['prize_pool']) ?> prize pool</div>
                                    </div>
                                    <a href="tournament-detail.php?id=<?= $related['id'] ?>" class="text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300 text-sm font-semibold">
                                        View Details →
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Tournament Schedule -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Tournament Schedule</h3>
                            <div class="space-y-3">
                                <div class="text-center">
                                    <a href="tournament-schedule.php?id=<?= $tournamentId ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                        <i class="fas fa-calendar-alt mr-2"></i>
                                        View Schedule & Bracket
                                    </a>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-300 text-center">
                                    Check match schedules, brackets, and live results
                                </div>
                            </div>
                        </div>

                        <!-- Tournament Stats -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Tournament Stats</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Total Prize Pool:</span>
                                    <span class="font-bold text-green-600"><?= formatCurrency($tournament['prize_pool']) ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Registered Players:</span>
                                    <span class="font-bold"><?= $tournament['registered_count'] ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Tournament Type:</span>
                                    <span class="font-bold"><?= ucfirst($tournament['tournament_type']) ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Game:</span>
                                    <span class="font-bold"><?= htmlspecialchars($tournament['game_name']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        // Toggle team selection based on registration type
        document.querySelectorAll('input[name="registration_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const teamSelection = document.getElementById('team-selection');
                if (teamSelection) {
                    teamSelection.classList.toggle('hidden', this.value !== 'team');
                }
            });
        });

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
