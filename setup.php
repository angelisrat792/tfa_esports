<?php
// Database setup script
// Run this once to initialize the database

require_once 'config/database.php';

try {
    // Read and execute the schema file
    $schema = file_get_contents('database/schema.sql');
    
    // Split the schema into individual statements
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    $pdo->beginTransaction();
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    $pdo->commit();
    
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Database Setup - Esports Hub</title>
        <script src='https://cdn.tailwindcss.com'></script>
        <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
    </head>
    <body class='bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center'>
        <div class='max-w-md w-full mx-4'>
            <div class='bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center'>
                <div class='w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4'>
                    <i class='fas fa-check text-white text-2xl'></i>
                </div>
                <h1 class='text-2xl font-bold text-gray-900 dark:text-white mb-2'>Database Setup Complete!</h1>
                <p class='text-gray-600 dark:text-gray-300 mb-6'>The database has been successfully initialized with all required tables and sample data.</p>
                <div class='space-y-2 text-sm text-gray-500 dark:text-gray-400 mb-6'>
                    <p>✓ Users table created</p>
                    <p>✓ Tournaments table created</p>
                    <p>✓ Games table created</p>
                    <p>✓ Teams table created</p>
                    <p>✓ Registrations table created</p>
                    <p>✓ Results table created</p>
                    <p>✓ Admin user created (admin@esportify.com / admin123)</p>
                    <p>✓ Sample games added</p>
                </div>
                <a href='index.php' class='bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300'>
                    Go to Homepage
                </a>
            </div>
        </div>
    </body>
    </html>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Database Setup Error - Esports Hub</title>
        <script src='https://cdn.tailwindcss.com'></script>
        <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
    </head>
    <body class='bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center'>
        <div class='max-w-md w-full mx-4'>
            <div class='bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center'>
                <div class='w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4'>
                    <i class='fas fa-exclamation-triangle text-white text-2xl'></i>
                </div>
                <h1 class='text-2xl font-bold text-gray-900 dark:text-white mb-2'>Setup Error</h1>
                <p class='text-gray-600 dark:text-gray-300 mb-4'>There was an error setting up the database:</p>
                <div class='bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg text-sm'>
                    " . htmlspecialchars($e->getMessage()) . "
                </div>
                <p class='text-sm text-gray-500 dark:text-gray-400 mt-4'>Please check your database configuration and try again.</p>
            </div>
        </div>
    </body>
    </html>";
}
?>
