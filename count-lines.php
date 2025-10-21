<?php
echo "<h1>Esports Hub - Lines of Code Count</h1>";

$totalLines = 0;
$fileCount = 0;
$fileTypes = [];

// Function to count lines in a file
function countLinesInFile($filePath) {
    if (file_exists($filePath)) {
        $lines = file($filePath);
        return count($lines);
    }
    return 0;
}

// Function to get file extension
function getFileExtension($filePath) {
    return strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
}

// Function to scan directory recursively
function scanDirectory($dir, &$totalLines, &$fileCount, &$fileTypes) {
    $files = glob($dir . '/*');
    
    foreach ($files as $file) {
        if (is_dir($file)) {
            // Skip certain directories
            if (strpos($file, 'node_modules') === false && 
                strpos($file, '.git') === false &&
                strpos($file, 'uploads') === false) {
                scanDirectory($file, $totalLines, $fileCount, $fileTypes);
            }
        } else {
            $extension = getFileExtension($file);
            
            // Count only code files
            if (in_array($extension, ['php', 'js', 'css', 'sql', 'html', 'md'])) {
                $lines = countLinesInFile($file);
                $totalLines += $lines;
                $fileCount++;
                
                if (!isset($fileTypes[$extension])) {
                    $fileTypes[$extension] = ['count' => 0, 'lines' => 0];
                }
                $fileTypes[$extension]['count']++;
                $fileTypes[$extension]['lines'] += $lines;
                
                echo "<p>" . basename($file) . " ($extension): $lines lines</p>";
            }
        }
    }
}

// Start scanning from current directory
scanDirectory('.', $totalLines, $fileCount, $fileTypes);

echo "<h2>Summary by File Type</h2>";
foreach ($fileTypes as $type => $data) {
    echo "<p><strong>$type files:</strong> {$data['count']} files, {$data['lines']} lines</p>";
}

echo "<h2>Total Project Statistics</h2>";
echo "<p><strong>Total Files:</strong> $fileCount</p>";
echo "<p><strong>Total Lines of Code:</strong> $totalLines</p>";

// Calculate some metrics
$avgLinesPerFile = $totalLines / $fileCount;
echo "<p><strong>Average Lines per File:</strong> " . round($avgLinesPerFile, 2) . "</p>";

// Show largest files
echo "<h2>Largest Files</h2>";
$allFiles = [];
function getAllFiles($dir, &$allFiles) {
    $files = glob($dir . '/*');
    foreach ($files as $file) {
        if (is_dir($file)) {
            if (strpos($file, 'node_modules') === false && 
                strpos($file, '.git') === false &&
                strpos($file, 'uploads') === false) {
                getAllFiles($file, $allFiles);
            }
        } else {
            $extension = getFileExtension($file);
            if (in_array($extension, ['php', 'js', 'css', 'sql', 'html', 'md'])) {
                $lines = countLinesInFile($file);
                $allFiles[] = ['name' => basename($file), 'path' => $file, 'lines' => $lines, 'type' => $extension];
            }
        }
    }
}

getAllFiles('.', $allFiles);
usort($allFiles, function($a, $b) {
    return $b['lines'] - $a['lines'];
});

echo "<ol>";
for ($i = 0; $i < min(10, count($allFiles)); $i++) {
    $file = $allFiles[$i];
    echo "<li>{$file['name']} ({$file['type']}): {$file['lines']} lines</li>";
}
echo "</ol>";

echo "<h2>Project Breakdown</h2>";
echo "<ul>";
echo "<li><strong>Core Application:</strong> Main PHP files for functionality</li>";
echo "<li><strong>Admin Panel:</strong> Complete admin management system</li>";
echo "<li><strong>Database:</strong> SQL schema and setup scripts</li>";
echo "<li><strong>Assets:</strong> JavaScript and CSS files</li>";
echo "<li><strong>Documentation:</strong> README and setup guides</li>";
echo "<li><strong>Test Files:</strong> Debugging and testing scripts</li>";
echo "</ul>";

echo "<h2>Feature Coverage</h2>";
echo "<ul>";
echo "<li>✅ User Authentication & Profiles</li>";
echo "<li>✅ Tournament Management</li>";
echo "<li>✅ Payment & Wallet System</li>";
echo "<li>✅ Image Upload & Management</li>";
echo "<li>✅ Tournament Scheduling</li>";
echo "<li>✅ Admin Dashboard</li>";
echo "<li>✅ Database Management</li>";
echo "<li>✅ PDF Generation</li>";
echo "<li>✅ Responsive Design</li>";
echo "<li>✅ Security Features</li>";
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lines of Code Count - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2 { color: #333; }
        p { margin: 5px 0; }
        ul, ol { margin-left: 20px; }
        li { margin-bottom: 3px; }
    </style>
</head>
<body>
</body>
</html>

