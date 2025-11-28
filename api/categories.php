<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$res = $conn->query('SELECT id, name FROM categories ORDER BY name');
$out = [];
while ($row = $res->fetch_assoc()) { $out[] = $row; }
echo json_encode($out);
?>