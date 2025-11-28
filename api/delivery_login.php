<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$in = json_decode(file_get_contents('php://input'), true);
$email = trim($in['email'] ?? '');
$password = $in['password'] ?? '';
if (!$email || !$password) { http_response_code(400); echo json_encode(['status'=>'error','error'=>'missing_fields']); exit; }
$conn->query("CREATE TABLE IF NOT EXISTS delivery_partners (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, phone VARCHAR(50) NOT NULL, vehicle VARCHAR(50) NOT NULL, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$stmt = $conn->prepare('SELECT id,name,email,phone,vehicle,password_hash FROM delivery_partners WHERE email=?');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row || !password_verify($password, $row['password_hash'])) { http_response_code(401); echo json_encode(['status'=>'invalid']); exit; }
unset($row['password_hash']);
echo json_encode(['status'=>'ok','partner'=>$row]);
?>