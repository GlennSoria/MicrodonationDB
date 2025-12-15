<?php
include 'config.php';

// Select wallet transactions with user name
$sql = "SELECT w.id, u.name AS user_name, w.amount, w.type, w.method, w.created_at
        FROM wallet_transactions w
        JOIN users u ON w.user_id = u.id
        ORDER BY w.created_at DESC";

$result = $conn->query($sql);

$transactions = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
}

echo json_encode($transactions);
exit;
?>
