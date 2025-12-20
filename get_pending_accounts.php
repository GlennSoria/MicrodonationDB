<?php
include 'config.php';
header('Content-Type: application/json');

// --- Fetch Pending Banks with User Name ---
$pendingBanks = [];
$res = $conn->query("
    SELECT lb.id, lb.user_id, u.name AS user_name, lb.account_number, lb.bank_name, 'bank' AS provider, lb.status, lb.created_at
    FROM linked_banks lb
    JOIN users u ON lb.user_id = u.id
    WHERE lb.status = 'pending'
    ORDER BY lb.created_at DESC
");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $pendingBanks[] = $row;
    }
}

// --- Fetch Pending GCash with User Name ---
$pendingGcash = [];
$res2 = $conn->query("
    SELECT lg.id, lg.user_id, u.name AS user_name, lg.account_name, lg.account_number, 'GCASH' AS bank_name, 'gcash' AS provider, lg.status, lg.created_at
    FROM linked_gcash lg
    JOIN users u ON lg.user_id = u.id
    WHERE lg.status = 'pending'
    ORDER BY lg.created_at DESC
");
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $pendingGcash[] = $row;
    }
}

// --- Combine Both ---
$pendingAccounts = array_merge($pendingBanks, $pendingGcash);

// Return JSON
echo json_encode($pendingAccounts);

$conn->close();
?>
