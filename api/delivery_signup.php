<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$in = json_decode(file_get_contents('php://input'), true);
$name = trim($in['name'] ?? '');
$email = trim($in['email'] ?? '');
$phone = trim($in['phone'] ?? '');
$vehicle = trim($in['vehicle'] ?? '');
$password = $in['password'] ?? '';
if (!$name || !$email || !$phone || !$vehicle || !$password) {
  http_response_code(400);
  echo json_encode(['status'=>'error','error'=>'missing_fields']);
  exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$conn->query("CREATE TABLE IF NOT EXISTS delivery_partners (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, phone VARCHAR(50) NOT NULL, vehicle VARCHAR(50) NOT NULL, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$stmt = $conn->prepare('INSERT INTO delivery_partners(name,email,phone,vehicle,password_hash) VALUES(?,?,?,?,?)');
$stmt->bind_param('sssss', $name, $email, $phone, $vehicle, $hash);
$stmt->execute();
echo json_encode(['status'=>'created','partner'=>['id'=>$stmt->insert_id,'name'=>$name,'email'=>$email,'phone'=>$phone,'vehicle'=>$vehicle]]);
?>