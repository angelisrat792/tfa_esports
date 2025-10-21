<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Esports Hub</title>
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
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">About Esports Hub</h1>
                <p class="text-xl text-gray-200">The ultimate platform for competitive gaming tournaments</p>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Mission -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Our Mission</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                        Esports Hub is dedicated to creating the most comprehensive and user-friendly platform for competitive gaming tournaments. 
                        We believe that every gamer deserves a fair chance to compete, showcase their skills, and connect with like-minded players 
                        from around the world.
                    </p>
                </div>

                <!-- What We Do -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                        <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900/20 rounded-lg flex items-center justify-center mb-6">
                            <i class="fas fa-trophy text-primary-600 dark:text-primary-400 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Tournament Management</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            We provide a complete tournament management system that handles everything from registration to results, 
                            making it easy for organizers to run successful events.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                        <div class="w-16 h-16 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center mb-6">
                            <i class="fas fa-users text-green-600 dark:text-green-400 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Community Building</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Our platform fosters a strong gaming community where players can connect, form teams, 
                            and build lasting friendships through competitive gaming.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                        <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900/20 rounded-lg flex items-center justify-center mb-6">
                            <i class="fas fa-medal text-purple-600 dark:text-purple-400 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Fair Competition</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            We ensure fair play and equal opportunities for all participants through robust 
                            anti-cheat measures and transparent tournament rules.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                        <div class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center mb-6">
                            <i class="fas fa-chart-line text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Player Development</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Our platform helps players track their progress, analyze their performance, 
                            and improve their skills through detailed statistics and leaderboards.
                        </p>
                    </div>
                </div>

                <!-- Stats -->
                <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-xl shadow-lg p-8 mb-12">
                    <h2 class="text-3xl font-bold text-white text-center mb-8">Platform Statistics</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">1000+</div>
                            <div class="text-gray-200">Active Players</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">500+</div>
                            <div class="text-gray-200">Tournaments</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">50+</div>
                            <div class="text-gray-200">Games Supported</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">$100K+</div>
                            <div class="text-gray-200">Prize Money</div>
                        </div>
                    </div>
                </div>

                <!-- Team -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white text-center mb-8">Our Team</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 text-center mb-8">
                        We're a passionate team of gamers, developers, and esports enthusiasts who are committed to 
                        revolutionizing the competitive gaming landscape.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-primary-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                                JD
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">John Doe</h3>
                            <p class="text-gray-600 dark:text-gray-300">Founder & CEO</p>
                        </div>
                        <div class="text-center">
                            <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                                JS
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Jane Smith</h3>
                            <p class="text-gray-600 dark:text-gray-300">CTO</p>
                        </div>
                        <div class="text-center">
                            <div class="w-24 h-24 bg-purple-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                                MJ
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Mike Johnson</h3>
                            <p class="text-gray-600 dark:text-gray-300">Head of Operations</p>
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
