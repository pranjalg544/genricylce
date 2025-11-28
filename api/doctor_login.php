<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$in = json_decode(file_get_contents('php://input'), true);
$name = trim($in['name'] ?? '');
$password = $in['password'] ?? '';
if (!$name || !$password) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'error' => 'missing_fields']);
  exit;
}
$conn->query("CREATE TABLE IF NOT EXISTS doctors (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, phone VARCHAR(50) NOT NULL, specialization VARCHAR(255) NOT NULL, license_no VARCHAR(100) NOT NULL UNIQUE, experience_years INT NOT NULL, address VARCHAR(500) NOT NULL, hospital VARCHAR(255), languages VARCHAR(255), password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$stmt = $conn->prepare('SELECT id,name,email,phone,specialization,license_no,experience_years,address,hospital,languages,password_hash,created_at FROM doctors WHERE name=?');
$stmt->bind_param('s', $name);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row || !password_verify($password, $row['password_hash'])) {
  http_response_code(401);
  echo json_encode(['status' => 'invalid']);
  exit;
}
unset($row['password_hash']);
echo json_encode(['status' => 'ok', 'doctor' => $row]);
?>