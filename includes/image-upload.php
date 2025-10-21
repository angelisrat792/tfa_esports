<?php
// Image upload and management functions

function uploadImage($file, $directory = 'uploads', $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'No file uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error: ' . $file['error']];
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'File too large. Maximum size is 5MB.'];
    }
    
    // Get file extension
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Check file type
    if (!in_array($fileExtension, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Create directory if it doesn't exist
    $uploadDir = __DIR__ . '/../' . $directory;
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $fileExtension;
    $filepath = $uploadDir . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true, 
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => $directory . '/' . $filename
        ];
    } else {
        return ['success' => false, 'error' => 'Failed to move uploaded file'];
    }
}

function resizeImage($sourcePath, $destinationPath, $maxWidth = 800, $maxHeight = 600, $quality = 85) {
    // Get image info
    $imageInfo = getimagesize($sourcePath);
    if (!$imageInfo) {
        return false;
    }
    
    $originalWidth = $imageInfo[0];
    $originalHeight = $imageInfo[1];
    $mimeType = $imageInfo['mime'];
    
    // Calculate new dimensions
    $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
    $newWidth = intval($originalWidth * $ratio);
    $newHeight = intval($originalHeight * $ratio);
    
    // Create image resource based on type
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($sourcePath);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($sourcePath);
            break;
        case 'image/webp':
            $sourceImage = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Create new image
    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Preserve transparency for PNG and GIF
    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
        $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
        imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Resize image
    imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
    
    // Save resized image
    $result = false;
    switch ($mimeType) {
        case 'image/jpeg':
            $result = imagejpeg($newImage, $destinationPath, $quality);
            break;
        case 'image/png':
            $result = imagepng($newImage, $destinationPath, 9);
            break;
        case 'image/gif':
            $result = imagegif($newImage, $destinationPath);
            break;
        case 'image/webp':
            $result = imagewebp($newImage, $destinationPath, $quality);
            break;
    }
    
    // Clean up
    imagedestroy($sourceImage);
    imagedestroy($newImage);
    
    return $result;
}

function createThumbnail($sourcePath, $destinationPath, $size = 150) {
    return resizeImage($sourcePath, $destinationPath, $size, $size, 90);
}

function deleteImage($imagePath) {
    if (file_exists($imagePath)) {
        return unlink($imagePath);
    }
    return true;
}

function getImageUrl($imagePath, $defaultImage = 'assets/images/default-avatar.png') {
    if ($imagePath && file_exists(__DIR__ . '/../' . $imagePath)) {
        return $imagePath;
    }
    return $defaultImage;
}

function validateImageFile($file) {
    $errors = [];
    
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        $errors[] = 'No file selected';
        return $errors;
    }
    
    // Check upload error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload failed with error code: ' . $file['error'];
        return $errors;
    }
    
    // Check file size (5MB max)
    if ($file['size'] > 5 * 1024 * 1024) {
        $errors[] = 'File too large. Maximum size is 5MB';
    }
    
    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        $errors[] = 'Invalid file type. Please upload a JPEG, PNG, GIF, or WebP image';
    }
    
    // Check if it's actually an image
    $imageInfo = getimagesize($file['tmp_name']);
    if (!$imageInfo) {
        $errors[] = 'File is not a valid image';
    }
    
    return $errors;
}

function generateImageVariants($sourcePath, $filename) {
    $variants = [];
    $uploadDir = dirname($sourcePath);
    $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    
    // Create thumbnail (150x150)
    $thumbnailPath = $uploadDir . '/' . $nameWithoutExt . '_thumb.' . $extension;
    if (createThumbnail($sourcePath, $thumbnailPath, 150)) {
        $variants['thumbnail'] = basename($thumbnailPath);
    }
    
    // Create medium size (400x300)
    $mediumPath = $uploadDir . '/' . $nameWithoutExt . '_medium.' . $extension;
    if (resizeImage($sourcePath, $mediumPath, 400, 300)) {
        $variants['medium'] = basename($mediumPath);
    }
    
    // Create large size (800x600)
    $largePath = $uploadDir . '/' . $nameWithoutExt . '_large.' . $extension;
    if (resizeImage($sourcePath, $largePath, 800, 600)) {
        $variants['large'] = basename($largePath);
    }
    
    return $variants;
}
?>
