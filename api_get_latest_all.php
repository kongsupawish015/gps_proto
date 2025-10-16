<?php
require 'db.php';
$users = $conn->query("SELECT id, fullname, phone FROM users ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$out = [];
foreach ($users as $u) {
  $t = "gps_user_" . $u['id'];
  $exists = $conn->query("SHOW TABLES LIKE '$t'")->fetch();
  if (!$exists) continue;
  $stmt = $conn->prepare("SELECT latitude, longitude, accuracy, created_at FROM `$t` ORDER BY id DESC LIMIT 1");
  $stmt->execute();
  $gps = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($gps) $out[] = array_merge($u, $gps);
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
