<?php
header('Content-Type: application/json');
include 'config.php';

if (!isset($_GET['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = intval($_GET['user_id']);

// Join donations with projects to get project title
$result = $conn->query("
  SELECT d.amount, p.title AS project_title, d.created_at
  FROM donations d
  JOIN projects p ON d.project_id = p.id
  WHERE d.user_id = $user_id
  ORDER BY d.id DESC
");

$out = [];
while ($row = $result->fetch_assoc()) {
    $out[] = $row;
}

echo json_encode($out);
