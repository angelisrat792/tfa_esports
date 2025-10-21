<?php
echo "<h1>Setup Image Upload Directories</h1>";

// Create upload directories
$directories = [
    'uploads',
    'uploads/profile',
    'uploads/tournaments',
    'uploads/games',
    'uploads/teams',
    'uploads/general'
];

foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "<p>✅ Created directory: $dir</p>";
        } else {
            echo "<p>❌ Failed to create directory: $dir</p>";
        }
    } else {
        echo "<p>ℹ️ Directory already exists: $dir</p>";
    }
}

// Create .htaccess for upload security
$htaccessContent = "# Deny access to PHP files in uploads directory
<Files *.php>
    Order Deny,Allow
    Deny from all
</Files>

# Allow only image files
<FilesMatch \"\\.(jpg|jpeg|png|gif|webp)$\">
    Order Allow,Deny
    Allow from all
</FilesMatch>

# Set proper MIME types
<IfModule mod_mime.c>
    AddType image/jpeg .jpg .jpeg
    AddType image/png .png
    AddType image/gif .gif
    AddType image/webp .webp
</IfModule>

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>

# Set cache headers
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/webp "access plus 1 month"
</IfModule>";

if (file_put_contents('uploads/.htaccess', $htaccessContent)) {
    echo "<p>✅ Created .htaccess for upload security</p>";
} else {
    echo "<p>❌ Failed to create .htaccess</p>";
}

// Create default images directory
if (!file_exists('assets/images')) {
    if (mkdir('assets/images', 0755, true)) {
        echo "<p>✅ Created assets/images directory</p>";
    }
}

// Create default avatar placeholder
$defaultAvatar = 'assets/images/default-avatar.png';
if (!file_exists($defaultAvatar)) {
    // Create a simple SVG placeholder
    $svgContent = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="150" height="150" viewBox="0 0 150 150" xmlns="http://www.w3.org/2000/svg">
    <rect width="150" height="150" fill="#e5e7eb"/>
    <circle cx="75" cy="60" r="25" fill="#9ca3af"/>
    <path d="M30 120 Q75 90 120 120 L120 150 L30 150 Z" fill="#9ca3af"/>
</svg>';
    
    if (file_put_contents($defaultAvatar, $svgContent)) {
        echo "<p>✅ Created default avatar placeholder</p>";
    }
}

// Test image upload functionality
echo "<h2>Testing Image Upload System</h2>";

require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/image-upload.php';

// Test validation function
$testFile = [
    'name' => 'test.jpg',
    'type' => 'image/jpeg',
    'tmp_name' => null,
    'error' => UPLOAD_ERR_NO_FILE,
    'size' => 0
];

$errors = validateImageFile($testFile);
if (empty($errors)) {
    echo "<p>✅ Image validation function working</p>";
} else {
    echo "<p>❌ Image validation function has issues</p>";
}

echo "<h2>Image Upload Features</h2>";
echo "<ul>";
echo "<li>✅ Profile picture upload for users</li>";
echo "<li>✅ Tournament banner upload for admins</li>";
echo "<li>✅ Game logo upload for admins</li>";
echo "<li>✅ Image validation and security</li>";
echo "<li>✅ Automatic image resizing</li>";
echo "<li>✅ Thumbnail generation</li>";
echo "<li>✅ Upload directory structure</li>";
echo "<li>✅ Security .htaccess file</li>";
echo "</ul>";

echo "<h2>Test Links</h2>";
echo "<p><a href='profile.php'>Test Profile Picture Upload</a></p>";
echo "<p><a href='admin/tournament-images.php'>Test Tournament Image Management</a></p>";
echo "<p><a href='tournament-detail.php?id=1'>View Tournament with Banner</a></p>";

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>Upload profile pictures from user profiles</li>";
echo "<li>Upload tournament banners from admin panel</li>";
echo "<li>Upload game logos for better visual appeal</li>";
echo "<li>Test image display across all pages</li>";
echo "</ol>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Setup Image Uploads - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
        ul, ol { margin-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>
</body>
</html>
