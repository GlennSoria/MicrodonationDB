<?php
header('Content-Type: application/json');
include 'config.php';

// Ensure POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get fields from POST
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$target_amount = $_POST['target_amount'] ?? 0;

// Basic validation
if (!$title || !$description || !$target_amount) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Handle image upload
$image_name = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_name = basename($_FILES['image']['name']);
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);

    // Create unique filename
    $new_name = 'project_' . time() . '.' . $ext;
    $upload_dir = '../assets/project-img/';

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $target_file = $upload_dir . $new_name;

    if (move_uploaded_file($file_tmp, $target_file)) {
        $image_name = $new_name;
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit;
    }
}

// Insert into database
$stmt = $conn->prepare(
    "INSERT INTO projects (title, description, target_amount, current_amount, status, created_at, image) 
     VALUES (?, ?, ?, 0, 'active', NOW(), ?)"
);

$stmt->bind_param("ssds", $title, $description, $target_amount, $image_name);
$success = $stmt->execute();
$stmt->close();

echo json_encode(['success' => $success]);
