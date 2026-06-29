<?php
$uploadDir = 'uploads/';

// Create uploads directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle File Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    $files = $_FILES['files'];
    
    // Normalize array structure for single vs multiple uploads
    $fileCount = is_array($files['name']) ? count($files['name']) : 1;
    
    for ($i = 0; $i < $fileCount; $i++) {
        $name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
        $tmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
        $error = is_array($files['error']) ? $files['error'][$i] : $files['error'];

        if ($error === UPLOAD_ERR_OK) {
            // Clean filename to prevent security issues
            $cleanName = time() . '_' . preg_replace("/[^a-zA-Z0-9.\-_]/", "", basename($name));
            move_uploaded_file($tmpName, $uploadDir . $cleanName);
        }
    }
    header('Location: index.php');
    exit;
}

// Handle File Deletion
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']); // basename prevents directory traversal attacks
    $filePath = $uploadDir . $fileToDelete;
    
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    header('Location: index.php');
    exit;
}