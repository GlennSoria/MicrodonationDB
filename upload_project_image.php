<?php
header('Content-Type: application/json');
include 'config.php';

// Check if project_id is provided
$project_id = intval($_POST['project_id'] ?? 0);
if ($project_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit;
}

// Check if file is uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No image uploaded or upload error']);
    exit;
}

// Directory to save images
$targetDir = __DIR__ . '../assets/project-img/';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

// Get uploaded file info
$fileTmp = $_FILES['image']['tmp_name'];
$fileName = basename($_FILES['image']['name']);
$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Only allow common image types
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($fileExt, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type']);
    exit;
}

// Rename file to project_{id}.{ext}
$newFileName = "project_{$project_id}." . $fileExt;
$targetFile = $targetDir . $newFileName;

// Move uploaded file to target directory
if (!move_uploaded_file($fileTmp, $targetFile)) {
    echo json_encode(['success' => false, 'message' => 'Failed to save image']);
    exit;
}

// Update project record in database
$stmt = $conn->prepare("UPDATE projects SET image = ? WHERE id = ?");
$stmt->bind_param("si", $newFileName, $project_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Image uploaded successfully', 'image' => $newFileName]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
$stmt->close();
