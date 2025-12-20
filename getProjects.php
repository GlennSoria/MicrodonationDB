<?php
header('Content-Type: application/json');
include 'config.php';

/**
 * Detect protocol
 */
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
  ? 'https'
  : 'http';

/**
 * Detect server IP or hostname
 */
$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_ADDR'] ?? 'localhost';

/**
 * Base URL for project images
 */
$baseUrl = "{$protocol}://{$host}/api/assets/project-img/";

/**
 * Placeholder image
 */
$placeholder = $baseUrl . "placeholder.png";

/**
 * Optional single project
 */
$project_id = intval($_GET['id'] ?? 0);

if ($project_id > 0) {
  $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
  $stmt->bind_param("i", $project_id);
  $stmt->execute();
  $res = $stmt->get_result();

  $projects = [];

  if ($row = $res->fetch_assoc()) {
    $row['image'] = !empty($row['image'])
      ? $baseUrl . $row['image']
      : $placeholder;
    $projects[] = $row;
  }

  echo json_encode($projects);
  exit;
}

/**
 * Fetch all active projects
 */
$res = $conn->query("SELECT * FROM projects WHERE status='active'");
$projects = [];

while ($row = $res->fetch_assoc()) {
  $row['image'] = !empty($row['image'])
    ? $baseUrl . $row['image']
    : $placeholder;
  $projects[] = $row;
}

echo json_encode($projects);
