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

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner_image'])) {
    $tournamentId = $_POST['tournament_id'] ?? '';
    
    if ($tournamentId) {
        require_once '../includes/image-upload.php';
        
        $file = $_FILES['banner_image'];
        $errors = validateImageFile($file);
        
        if (empty($errors)) {
            $uploadResult = uploadImage($file, 'uploads/tournaments');
            
            if ($uploadResult['success']) {
                // Update tournament banner
                $stmt = $pdo->prepare("UPDATE tournaments SET banner_image = ? WHERE id = ?");
                if ($stmt->execute([$uploadResult['url'], $tournamentId])) {
                    $success = 'Tournament banner updated successfully!';
                    logActivity($pdo, $_SESSION['user_id'], 'tournament_image_update', "Updated banner for tournament ID: $tournamentId");
                } else {
                    $error = 'Failed to update tournament banner.';
                }
            } else {
                $error = $uploadResult['error'];
            }
        } else {
            $error = implode(', ', $errors);
        }
    } else {
        $error = 'Please select a tournament.';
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
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament Images - Admin Panel</title>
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
                    <a href="schedule-management.php" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                        <i class="fas fa-calendar-alt mr-3"></i>Schedule Management
                    </a>
                    <a href="tournament-images.php" class="flex items-center px-4 py-2 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900 rounded-lg">
                        <i class="fas fa-image mr-3"></i>Tournament Images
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
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Tournament Images</h1>
                        <p class="text-gray-600 dark:text-gray-300">Manage tournament banners and images</p>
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

                <!-- Upload Form -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Upload Tournament Banner</h2>
                    
                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tournament</label>
                            <select name="tournament_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Select Tournament</option>
                                <?php foreach ($tournaments as $tournament): ?>
                                <option value="<?= $tournament['id'] ?>"><?= htmlspecialchars($tournament['title']) ?> (<?= htmlspecialchars($tournament['game_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Banner Image</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:border-primary-500 transition-colors">
                                <div class="space-y-1 text-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600 dark:text-gray-300">
                                        <label for="banner_image" class="relative cursor-pointer bg-white dark:bg-gray-700 rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                            <span>Upload a file</span>
                                            <input id="banner_image" name="banner_image" type="file" class="sr-only" accept="image/*" required>
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF, WebP up to 5MB</p>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Upload Banner
                        </button>
                    </form>
                </div>

                <!-- Tournament List -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Tournament Images</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($tournaments as $tournament): ?>
                        <div class="border border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden">
                            <!-- Tournament Banner -->
                            <div class="h-48 bg-gray-200 dark:bg-gray-700 relative">
                                <?php if ($tournament['banner_image']): ?>
                                    <img src="<?= htmlspecialchars($tournament['banner_image']) ?>" 
                                         alt="<?= htmlspecialchars($tournament['title']) ?>" 
                                         class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="flex items-center justify-center h-full text-gray-400">
                                        <i class="fas fa-image text-4xl"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Status Badge -->
                                <div class="absolute top-2 right-2">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        <?= $tournament['banner_image'] ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 
                                            'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-300' ?>">
                                        <?= $tournament['banner_image'] ? 'Has Banner' : 'No Banner' ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Tournament Info -->
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">
                                    <?= htmlspecialchars($tournament['title']) ?>
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                    <?= htmlspecialchars($tournament['game_name']) ?>
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <?= $tournament['registered_count'] ?> participants
                                </p>
                                
                                <div class="mt-4 flex gap-2">
                                    <a href="../tournament-detail.php?id=<?= $tournament['id'] ?>" 
                                       class="flex-1 text-center px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    <button onclick="uploadBanner(<?= $tournament['id'] ?>)" 
                                            class="flex-1 px-3 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm">
                                        <i class="fas fa-upload mr-1"></i>Upload
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function uploadBanner(tournamentId) {
            const select = document.querySelector('select[name="tournament_id"]');
            const fileInput = document.querySelector('input[name="banner_image"]');
            
            select.value = tournamentId;
            fileInput.click();
            
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    this.form.submit();
                }
            });
        }
    </script>
</body>
</html>
