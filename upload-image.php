<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/image-upload.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Please login to upload images']);
    exit;
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$type = $_POST['type'] ?? '';
$targetId = $_POST['target_id'] ?? '';

if (empty($type) || empty($targetId)) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

// Validate file upload
if (!isset($_FILES['image']) || empty($_FILES['image']['tmp_name'])) {
    echo json_encode(['success' => false, 'error' => 'No image file provided']);
    exit;
}

$file = $_FILES['image'];
$errors = validateImageFile($file);

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
    exit;
}

try {
    // Determine upload directory based on type
    $uploadDir = 'uploads/' . $type;
    
    // Upload the image
    $uploadResult = uploadImage($file, $uploadDir);
    
    if (!$uploadResult['success']) {
        echo json_encode(['success' => false, 'error' => $uploadResult['error']]);
        exit;
    }
    
    // Generate image variants
    $variants = generateImageVariants($uploadResult['filepath'], $uploadResult['filename']);
    
    // Update database based on type
    $imageUrl = $uploadResult['url'];
    $success = false;
    
    switch ($type) {
        case 'profile':
            if ($targetId == $_SESSION['user_id'] || isAdmin()) {
                $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $success = $stmt->execute([$imageUrl, $targetId]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Unauthorized to update this profile']);
                exit;
            }
            break;
            
        case 'tournament':
            if (isAdmin()) {
                $stmt = $pdo->prepare("UPDATE tournaments SET banner_image = ? WHERE id = ?");
                $success = $stmt->execute([$imageUrl, $targetId]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Only admins can update tournament images']);
                exit;
            }
            break;
            
        case 'game':
            if (isAdmin()) {
                $stmt = $pdo->prepare("UPDATE games SET logo = ? WHERE id = ?");
                $success = $stmt->execute([$imageUrl, $targetId]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Only admins can update game logos']);
                exit;
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'error' => 'Invalid image type']);
            exit;
    }
    
    if ($success) {
        // Log activity
        logActivity($pdo, $_SESSION['user_id'], 'image_upload', "Uploaded {$type} image");
        
        echo json_encode([
            'success' => true,
            'image_url' => $imageUrl,
            'variants' => $variants,
            'message' => 'Image uploaded successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update database']);
    }
    
} catch (Exception $e) {
    error_log('Image upload error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Upload failed. Please try again.']);
}
?>
