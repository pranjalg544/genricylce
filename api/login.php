<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$input = json_decode(file_get_contents('php://input'), true);
$email = isset($input['email']) ? trim($input['email']) : '';
$password = isset($input['password']) ? $input['password'] : '';
if (!$email || !$password) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'error' => 'missing_fields']);
  exit;
}
$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role VARCHAR(50) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$stmt = $conn->prepare('SELECT id,name,email,password_hash,role,created_at FROM users WHERE email=?');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row || !password_verify($password, $row['password_hash'])) {
  http_response_code(401);
  echo json_encode(['status' => 'invalid']);
  exit;
}
unset($row['password_hash']);
echo json_encode(['status' => 'ok', 'user' => $row]);
?>