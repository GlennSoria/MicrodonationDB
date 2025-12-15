<?php
header('Content-Type: application/json');
include 'config.php';

// Query to join donations, users, and projects
$query = "
    SELECT 
        d.id AS donation_id,
        u.name AS user_name,
        p.title AS project_title,
        d.amount,
        d.status AS donation_status,
        d.created_at
    FROM donations d
    JOIN users u ON d.user_id = u.id
    JOIN projects p ON d.project_id = p.id
    ORDER BY d.created_at DESC
";

$result = $conn->query($query);

$donations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
}

echo json_encode($donations);
exit;
