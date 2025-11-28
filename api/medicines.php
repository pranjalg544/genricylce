<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$sql = "SELECT m.id, m.slug, m.name, m.generic_name, m.brand, m.description, m.price, m.stock, m.image_url, c.name AS category_name FROM medicines m LEFT JOIN categories c ON m.category_id = c.id ORDER BY m.name";
$res = $conn->query($sql);
$out = [];
while ($row = $res->fetch_assoc()) { $out[] = $row; }
echo json_encode($out);
?>