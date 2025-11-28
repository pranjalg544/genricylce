<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$env = [];
$dotenv = __DIR__ . '/.env';
if (is_file($dotenv)) {
  $parsed = parse_ini_file($dotenv, false, INI_SCANNER_RAW);
  if (is_array($parsed)) {
    $env = $parsed;
  }
}
$host = getenv('DB_HOST') ?: ($env['DB_HOST'] ?? 'localhost');
$user = getenv('DB_USER') ?: ($env['DB_USER'] ?? 'root');
$pass = getenv('DB_PASS') ?: ($env['DB_PASS'] ?? 'pranjal');
$db = getenv('DB_NAME') ?: ($env['DB_NAME'] ?? 'medic');
$portVal = getenv('DB_PORT') ?: ($env['DB_PORT'] ?? '3306');
$port = intval($portVal);
$conn = new mysqli($host, $user, $pass, $db, $port);
$conn->set_charset('utf8mb4');
if (isset($_GET['ping'])) {
  if ($conn->ping()) {
    echo 'Connected successfully!';
  } else {
    http_response_code(500);
    echo 'Connection ping failed';
  }
}
?>
