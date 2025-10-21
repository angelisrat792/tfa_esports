<footer class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <i class="fas fa-trophy text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-bold">Esports Hub</span>
                </div>
                <p class="text-gray-400 mb-4">
                    The premier platform for competitive gaming tournaments. Join thousands of players in epic battles and showcase your skills.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-discord"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="index.php" class="text-gray-400 hover:text-white transition-colors duration-300">Home</a></li>
                    <li><a href="tournaments.php" class="text-gray-400 hover:text-white transition-colors duration-300">Tournaments</a></li>
                    <li><a href="leaderboard.php" class="text-gray-400 hover:text-white transition-colors duration-300">Leaderboard</a></li>
                    <li><a href="about.php" class="text-gray-400 hover:text-white transition-colors duration-300">About Us</a></li>
                    <li><a href="contact.php" class="text-gray-400 hover:text-white transition-colors duration-300">Contact</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Support</h3>
                <ul class="space-y-2">
                    <li><a href="faq.php" class="text-gray-400 hover:text-white transition-colors duration-300">FAQ</a></li>
                    <li><a href="support.php" class="text-gray-400 hover:text-white transition-colors duration-300">Help Center</a></li>
                    <li><a href="terms.php" class="text-gray-400 hover:text-white transition-colors duration-300">Terms of Service</a></li>
                    <li><a href="privacy.php" class="text-gray-400 hover:text-white transition-colors duration-300">Privacy Policy</a></li>
                    <li><a href="refund.php" class="text-gray-400 hover:text-white transition-colors duration-300">Refund Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-envelope text-primary-500"></i>
                        <span class="text-gray-400">support@esportify.com</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-phone text-primary-500"></i>
                        <span class="text-gray-400">+1 (555) 123-4567</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt text-primary-500"></i>
                        <span class="text-gray-400">123 Gaming Street, Esports City</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © <?= date('Y') ?> Esports Hub. All rights reserved.
                </p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span class="text-gray-400 text-sm">Powered by</span>
                    <div class="flex items-center space-x-2">
                        <span class="text-primary-500 font-bold">Esports Hub</span>
                        <span class="text-gray-400 text-sm">v1.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
