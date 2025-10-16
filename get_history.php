<?php
require 'db.php';

$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) { echo "[]"; exit; }

$table = "gps_user_" . $user_id;
$exists = $conn->query("SHOW TABLES LIKE '$table'")->fetch();
if (!$exists) { echo "[]"; exit; }

$start = $_GET['start'] ?? null;
$end   = $_GET['end']   ?? null;

if ($start && $end) {
  // แปลงค่า datetime-local จาก HTML เป็นรูปแบบ SQL ที่สมบูรณ์
  $stmt = $conn->prepare("SELECT latitude, longitude, accuracy, created_at FROM `$table` 
                          WHERE created_at BETWEEN ? AND ? ORDER BY id ASC");
  $stmt->execute([$start, $end]);
} else {
  $stmt = $conn->prepare("SELECT latitude, longitude, accuracy, created_at FROM `$table` ORDER BY id ASC");
  $stmt->execute();
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
