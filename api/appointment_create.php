<?php
header('Content-Type: application/json');
require __DIR__ . '/../database/db_connect.php';
$in = json_decode(file_get_contents('php://input'), true);
$date = trim($in['date'] ?? '');
$time = trim($in['time'] ?? '');
$time = preg_match('/^\d{2}:\d{2}$/', $time) ? ($time . ':00') : $time;
$patient = trim($in['patient'] ?? '');
$purpose = trim($in['purpose'] ?? '');
$status = trim($in['status'] ?? 'Upcoming');
if (!$date || !$time || !$patient || !$purpose) {
  http_response_code(400);
  echo json_encode(['status'=>'error','error'=>'missing_fields']);
  exit;
}
$conn->query("CREATE TABLE IF NOT EXISTS appointments (id INT AUTO_INCREMENT PRIMARY KEY, patient VARCHAR(255) NOT NULL, purpose VARCHAR(255) NOT NULL, appt_date DATE NOT NULL, appt_time TIME NOT NULL, status VARCHAR(50) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$stmt = $conn->prepare('INSERT INTO appointments(patient,purpose,appt_date,appt_time,status) VALUES(?,?,?,?,?)');
$stmt->bind_param('sssss', $patient, $purpose, $date, $time, $status);
$stmt->execute();
echo json_encode(['status'=>'created','id'=>$stmt->insert_id]);
?>