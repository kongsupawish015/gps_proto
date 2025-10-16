<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mqtt_gps";

try {
  $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  http_response_code(500);
  die("DB error: " . $e->getMessage());
}
?>
