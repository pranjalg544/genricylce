<?php
require __DIR__ . '/../database/db_connect.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Categories
$conn->query("CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) UNIQUE NOT NULL)");
// Medicines
$conn->query("CREATE TABLE IF NOT EXISTS medicines (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(255), name VARCHAR(255) NOT NULL, generic_name VARCHAR(255), brand VARCHAR(255), description TEXT, price DECIMAL(10,2) NOT NULL, stock INT DEFAULT 0, category_id INT, image_url VARCHAR(500), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(category_id), FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL)");
// Seed categories
$res = $conn->query('SELECT COUNT(*) AS c FROM categories');
if (($res->fetch_assoc()['c'] ?? 0) == 0) {
  $cats = ['Pain Relief','Antibiotic','Diabetes','Vitamins','Cardiovascular','Antiseptic','Digestive','Prescription'];
  $stmt = $conn->prepare('INSERT INTO categories(name) VALUES(?)');
  foreach ($cats as $n) { $stmt->bind_param('s', $n); $stmt->execute(); }
}
// Seed medicines
$res = $conn->query('SELECT COUNT(*) AS c FROM medicines');
if (($res->fetch_assoc()['c'] ?? 0) == 0) {
  // Map category name to id
  $map = [];
  $r = $conn->query('SELECT id,name FROM categories');
  while ($row = $r->fetch_assoc()) { $map[$row['name']] = $row['id']; }
  $items = [
    ['paracetamol','Paracetamol 500mg Tablets','Paracetamol','Bell\'s','Pain relief and fever reducer.',45.0,1000,$map['Pain Relief'],'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=200&h=200&fit=crop&crop=center'],
    ['ibuprofen','Ibuprofen 400mg Tablets','Ibuprofen','Generic','NSAID for pain and inflammation.',65.0,800,$map['Pain Relief'],'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=200&h=200&fit=crop&crop=center'],
    ['amoxicillin','Amoxicillin 500mg Capsules','Amoxicillin','Generic','Broad-spectrum antibiotic.',120.0,500,$map['Antibiotic'],'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=200&h=200&fit=crop&crop=center']
  ];
  $stmt = $conn->prepare('INSERT INTO medicines(slug,name,generic_name,brand,description,price,stock,category_id,image_url) VALUES(?,?,?,?,?,?,?,?,?)');
  foreach ($items as $m) { $stmt->bind_param('ssssdiiss', $m[0],$m[1],$m[2],$m[3],$m[4],$m[5],$m[6],$m[7],$m[8]); $stmt->execute(); }
}
echo 'Schema initialized';
?>