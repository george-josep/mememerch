<?php
// File Upload Functions

require_once __DIR__ . '/../config/config.php';

/**
 * Upload a file
 */
function uploadFile($file, $subfolder = '') {
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
    }
    
    // Get file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    
    // Create upload directory if it doesn't exist
    $uploadDir = UPLOAD_DIR . $subfolder;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true,
            'message' => 'File uploaded successfully',
            'filename' => $subfolder . $filename,
            'path' => $filepath
        ];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

/**
 * Delete a file
 */
function deleteFile($filename) {
    $filepath = UPLOAD_DIR . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
        return ['success' => true, 'message' => 'File deleted successfully'];
    }
    return ['success' => false, 'message' => 'File not found'];
}

/**
 * Get file URL
 */
function getFileUrl($filename) {
    if (empty($filename)) {
        return SITE_URL . 'assets/images/placeholder.jpg';
    }
    
    // If it's already a full URL, return as is
    if (strpos($filename, 'http') === 0) {
        return $filename;
    }
    
    // If it starts with 'uploads/', return uploads URL
    if (strpos($filename, 'uploads/') === 0) {
        return UPLOAD_URL . substr($filename, 8);
    }
    
    // If it starts with 'products/', it's an uploaded product image
    if (strpos($filename, 'products/') === 0) {
        return UPLOAD_URL . $filename;
    }
    
    // If it starts with 'images/', it's an assets image
    if (strpos($filename, 'images/') === 0) {
        return SITE_URL . 'assets/' . $filename;
    }
    
    // Otherwise, return assets URL
    return SITE_URL . $filename;
}
?>

