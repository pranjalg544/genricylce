<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$in = json_decode(file_get_contents('php://input'), true);
$name = trim($in['name'] ?? '');
$password = $in['password'] ?? '';
$email = trim($in['email'] ?? '');
$phone = trim($in['phone'] ?? '');
$specialization = trim($in['specialization'] ?? '');
$license_no = trim($in['license_no'] ?? '');
$experience_years_raw = $in['experience_years'] ?? null;
$experience_years = is_numeric($experience_years_raw) ? intval($experience_years_raw) : null;
$address = trim($in['address'] ?? '');
$hospital = trim($in['hospital'] ?? '');
$languages = trim($in['languages'] ?? '');
if (!$name || !$password || !$email || !$phone || !$specialization || !$license_no || $experience_years === null || $experience_years < 0 || !$address) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'error' => 'missing_fields']);
  exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$conn->query("CREATE TABLE IF NOT EXISTS doctors (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, phone VARCHAR(50) NOT NULL, specialization VARCHAR(255) NOT NULL, license_no VARCHAR(100) NOT NULL UNIQUE, experience_years INT NOT NULL, address VARCHAR(500) NOT NULL, hospital VARCHAR(255), languages VARCHAR(255), password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
try {
  $stmt = $conn->prepare('INSERT INTO doctors(name,email,phone,specialization,license_no,experience_years,address,hospital,languages,password_hash) VALUES(?,?,?,?,?,?,?,?,?,?)');
  $stmt->bind_param('sssssissss', $name, $email, $phone, $specialization, $license_no, $experience_years, $address, $hospital, $languages, $hash);
  $stmt->execute();
  $id = $stmt->insert_id;
  $res = $conn->query('SELECT id,name,email,phone,specialization,license_no,experience_years,address,hospital,languages,created_at FROM doctors WHERE id=' . intval($id));
  echo json_encode(['status' => 'created', 'doctor' => $res->fetch_assoc()]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['status' => 'error', 'error' => 'server_error']);
}
?>