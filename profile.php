<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user data
$user = getUserById($pdo, $user_id);

// Get wallet data
$wallet = getWallet($pdo, $user_id);
$walletTransactions = getWalletTransactions($pdo, $user_id, 10);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email is already taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        
        if ($stmt->fetch()) {
            $error = 'This email is already taken by another user.';
        } else {
            // Update user data
            try {
                if ($new_password) {
                    // Password change requested
                    if (empty($current_password)) {
                        $error = 'Current password is required to change password.';
                    } elseif (!verifyPassword($current_password, $user['password'])) {
                        $error = 'Current password is incorrect.';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'New password must be at least 6 characters long.';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New passwords do not match.';
                    } else {
                        // Update with new password
                        $hashed_password = hashPassword($new_password);
                        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, updated_at = NOW() WHERE id = ?");
                        $stmt->execute([$name, $email, $hashed_password, $user_id]);
                        
                        $success = 'Profile updated successfully!';
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        
                        logActivity($pdo, $user_id, 'profile_update', 'Profile updated with password change');
                    }
                } else {
                    // Update without password change
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$name, $email, $user_id]);
                    
                    $success = 'Profile updated successfully!';
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    
                    logActivity($pdo, $user_id, 'profile_update', 'Profile updated');
                }
                
                // Refresh user data
                $user = getUserById($pdo, $user_id);
                
            } catch (PDOException $e) {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Esports Hub</title>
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
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Profile Settings</h1>
                <p class="text-xl text-gray-200">Manage your account information and preferences</p>
            </div>
        </div>
    </section>

    <!-- Profile Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Profile Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <div class="text-center">
                                <!-- Profile Picture -->
                                <div class="relative inline-block mb-4">
                                    <?php if ($user['profile_picture']): ?>
                                        <img src="<?= htmlspecialchars($user['profile_picture']) ?>" 
                                             alt="Profile Picture" 
                                             class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-white dark:border-gray-700 shadow-lg">
                                    <?php else: ?>
                                        <div class="w-24 h-24 bg-primary-500 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto border-4 border-white dark:border-gray-700 shadow-lg">
                                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Upload Button -->
                                    <button type="button" 
                                            onclick="document.getElementById('profile-picture-upload').click()"
                                            class="absolute bottom-0 right-0 bg-primary-600 text-white rounded-full p-2 hover:bg-primary-700 transition-colors shadow-lg">
                                        <i class="fas fa-camera text-sm"></i>
                                    </button>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2"><?= htmlspecialchars($user['name']) ?></h2>
                                <p class="text-gray-600 dark:text-gray-300 mb-4"><?= htmlspecialchars($user['email']) ?></p>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    Member since <?= formatDate($user['created_at'], 'M Y') ?>
                                </div>
                                
                                <!-- Hidden file input -->
                                <input type="file" id="profile-picture-upload" class="hidden" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <!-- Profile Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Edit Profile</h2>
                            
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

                            <form method="POST" class="space-y-6">
                                <!-- Basic Information -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Full Name
                                            </label>
                                            <input type="text" id="name" name="name" required
                                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors duration-300"
                                                   value="<?= htmlspecialchars($user['name']) ?>">
                                        </div>
                                        
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Email Address
                                            </label>
                                            <input type="email" id="email" name="email" required
                                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors duration-300"
                                                   value="<?= htmlspecialchars($user['email']) ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Change -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Change Password</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Leave password fields empty if you don't want to change your password.</p>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Current Password
                                            </label>
                                            <input type="password" id="current_password" name="current_password"
                                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors duration-300"
                                                   placeholder="Enter current password">
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    New Password
                                                </label>
                                                <input type="password" id="new_password" name="new_password"
                                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors duration-300"
                                                       placeholder="Enter new password">
                                            </div>
                                            
                                            <div>
                                                <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Confirm New Password
                                                </label>
                                                <input type="password" id="confirm_password" name="confirm_password"
                                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors duration-300"
                                                       placeholder="Confirm new password">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end">
                                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300">
                                        <i class="fas fa-save mr-2"></i>Update Profile
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Wallet Section -->
                <div class="max-w-4xl mx-auto mt-8">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                <i class="fas fa-wallet mr-2"></i>My Wallet
                            </h2>
                            <button onclick="openTopUpModal()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                <i class="fas fa-plus mr-2"></i>Add Money
                            </button>
                        </div>

                        <!-- Wallet Balance -->
                        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 mb-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-white text-lg font-semibold">Current Balance</h3>
                                    <p class="text-green-100 text-sm">Available for tournament registrations</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-white text-3xl font-bold"><?= formatCurrency($wallet['balance']) ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Transactions</h3>
                            <?php if (empty($walletTransactions)): ?>
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-receipt text-4xl mb-4"></i>
                                    <p>No transactions yet</p>
                                    <p class="text-sm">Add money to your wallet to get started</p>
                                </div>
                            <?php else: ?>
                                <div class="space-y-3">
                                    <?php foreach ($walletTransactions as $transaction): ?>
                                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full flex items-center justify-center mr-4 <?= $transaction['type'] === 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?>">
                                                    <i class="fas <?= $transaction['type'] === 'credit' ? 'fa-plus' : 'fa-minus' ?>"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($transaction['description']) ?></p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                                        <?= formatDate($transaction['created_at'], 'M d, Y H:i') ?>
                                                        <?php if ($transaction['payment_method']): ?>
                                                            • <?= ucfirst($transaction['payment_method']) ?>
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold <?= $transaction['type'] === 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                                    <?= $transaction['type'] === 'credit' ? '+' : '-' ?><?= formatCurrency($transaction['amount']) ?>
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    Balance: <?= formatCurrency($transaction['balance_after']) ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top-up Modal -->
    <div id="topUpModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add Money to Wallet</h3>
                        <button onclick="closeTopUpModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form id="topUpForm" method="POST" action="wallet-topup.php">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount</label>
                            <input type="number" name="amount" id="amount" min="1" step="0.01" required
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500"
                                   placeholder="Enter amount">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Payment Method</label>
                            <select name="payment_method" id="payment_method" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                <option value="">Select payment method</option>
                                <option value="paypal">PayPal</option>
                                <option value="visa">Visa Card</option>
                                <option value="mastercard">Mastercard</option>
                                <option value="bkash">bKash</option>
                                <option value="nagad">Nagad</option>
                            </select>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeTopUpModal()" 
                                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-300">
                                Add Money
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        function openTopUpModal() {
            document.getElementById('topUpModal').classList.remove('hidden');
        }
        
        function closeTopUpModal() {
            document.getElementById('topUpModal').classList.add('hidden');
        }
        
        // Close modal when clicking outside
        document.getElementById('topUpModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTopUpModal();
            }
        });
    </script>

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

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Profile Picture Upload
        document.getElementById('profile-picture-upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            // Validate file
            if (file.size > 5 * 1024 * 1024) {
                alert('File too large. Maximum size is 5MB.');
                return;
            }
            
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }
            
            // Show loading
            const button = document.querySelector('button[onclick*="profile-picture-upload"]');
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin text-sm"></i>';
            button.disabled = true;
            
            // Upload file
            const formData = new FormData();
            formData.append('image', file);
            formData.append('type', 'profile');
            formData.append('target_id', '<?= $user_id ?>');
            
            fetch('upload-image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update profile picture
                    const profileImg = document.querySelector('.relative img');
                    if (profileImg) {
                        profileImg.src = data.image_url + '?t=' + Date.now();
                    } else {
                        // Replace initial with image
                        const initialDiv = document.querySelector('.relative div');
                        if (initialDiv) {
                            initialDiv.outerHTML = `<img src="${data.image_url}?t=${Date.now()}" alt="Profile Picture" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-white dark:border-gray-700 shadow-lg">`;
                        }
                    }
                    
                    // Show success message
                    showMessage('Profile picture updated successfully!', 'success');
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Upload failed. Please try again.');
            })
            .finally(() => {
                // Reset button
                button.innerHTML = originalContent;
                button.disabled = false;
                e.target.value = '';
            });
        });
        
        function showMessage(message, type) {
            // Remove existing messages
            const existingMessage = document.querySelector('.profile-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `profile-message fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 
                'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'
            }`;
            messageDiv.textContent = message;
            
            document.body.appendChild(messageDiv);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 3000);
        }
    </script>
</body>
</html>
