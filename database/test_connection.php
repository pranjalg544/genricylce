<?php
try {
  require __DIR__ . '/db_connect.php';
  if ($conn->ping()) {
    $res = $conn->query('SELECT DATABASE() AS db');
    $row = $res->fetch_assoc();
    echo 'Connected to MySQL. Database: ' . ($row ? $row['db'] : 'unknown');
  } else {
    http_response_code(500);
    echo 'Connection ping failed.';
  }
} catch (Throwable $e) {
  http_response_code(500);
  echo 'Connection error: ' . $e->getMessage();
}
?>
