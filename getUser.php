<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT wallet FROM users WHERE id=$id");
echo json_encode($result->fetch_assoc());
