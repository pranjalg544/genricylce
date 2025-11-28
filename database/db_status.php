<?php
header('Content-Type: application/json');
require __DIR__ . '/db_connect.php';
$out = ['connected' => false];
try {
  $conn->ping();
  $dbRes = $conn->query('SELECT DATABASE() AS db');
  $dbRow = $dbRes ? $dbRes->fetch_assoc() : null;
  $tables = [];
  $tRes = $conn->query('SHOW TABLES');
  if ($tRes) {
    while ($r = $tRes->fetch_array()) {
      $tables[] = $r[0];
    }
  }
  $out = [
    'connected' => true,
    'database' => $dbRow ? $dbRow['db'] : null,
    'server' => $conn->server_info,
    'tables' => $tables
  ];
} catch (Throwable $e) {
  http_response_code(500);
  $out = ['connected' => false, 'error' => $e->getMessage()];
}
echo json_encode($out);
?>
