<?php
include 'config.php';
$res = $conn->query("SELECT * FROM projects WHERE status='active'");
$projects = [];
while($row=$res->fetch_assoc()) $projects[]=$row;
echo json_encode($projects);
?>