<?php
header('Content-Type: application/json');
include '../config.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get POST data (works with multipart/form-data)
$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? null;
$description = $_POST['description'] ?? null;
$target_amount = $_POST['target_amount'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$title || !$description || !$target_amount || !$status) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Handle image upload if exists
$image_name = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_name = basename($_FILES['image']['name']);
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);

    // Unique filename
    $new_name = 'project_' . $id . '_' . time() . '.' . $ext;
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

// Prepare UPDATE statement
if ($image_name) {
    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, target_amount=?, status=?, image=? WHERE id=?");
    $stmt->bind_param("ssdssi", $title, $description, $target_amount, $status, $image_name, $id);
} else {
    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, target_amount=?, status=? WHERE id=?");
    $stmt->bind_param("ssdsi", $title, $description, $target_amount, $status, $id);
}

// Execute and return result
$success = $stmt->execute();
$stmt->close();

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Project updated successfully' : 'Failed to update project'
]);
