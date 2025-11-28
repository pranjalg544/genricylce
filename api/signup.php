<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$input = json_decode(file_get_contents('php://input'), true);
$name = isset($input['name']) ? trim($input['name']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$password = isset($input['password']) ? $input['password'] : '';
$role = isset($input['role']) ? trim($input['role']) : 'user';
if (!$name || !$email || !$password) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'error' => 'missing_fields']);
  exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role VARCHAR(50) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
try {
  $stmt = $conn->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');
  $stmt->bind_param('ssss', $name, $email, $hash, $role);
  $stmt->execute();
  $id = $stmt->insert_id;
  $res = $conn->query('SELECT id,name,email,role,created_at FROM users WHERE id=' . intval($id));
  $row = $res->fetch_assoc();
  echo json_encode(['status' => 'created', 'user' => $row]);
} catch (Throwable $e) {
  if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'duplicate') !== false) {
    http_response_code(409);
    echo json_encode(['status' => 'exists']);
  } else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'error' => 'server_error']);
  }
}
?>