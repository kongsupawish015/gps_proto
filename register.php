<?php
require 'db.php';

function respond($arr) {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

$isJson = stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false;
if ($isJson) {
  $data = json_decode(file_get_contents('php://input'), true) ?: [];
} else {
  $data = $_POST;
}

$fullname = trim($data['fullname'] ?? '');
$phone    = trim($data['phone'] ?? '');
$password = trim($data['password'] ?? '');

if (!$fullname || !$phone || !$password) {
  if ($isJson) respond(["status"=>"error","message"=>"กรอกข้อมูลไม่ครบ"]);
}

try {
  if ($fullname && $phone && $password) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE phone=?");
    $stmt->execute([$phone]);
    if ($stmt->fetch()) {
      if ($isJson) respond(["status"=>"error","message"=>"เบอร์นี้ถูกใช้แล้ว"]);
    }
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users(fullname,phone,password) VALUES (?,?,?)");
    $stmt->execute([$fullname,$phone,$hash]);
    $user_id = $conn->lastInsertId();

    $table = "gps_user_" . $user_id;
    $conn->exec("CREATE TABLE IF NOT EXISTS `$table`(
      id INT AUTO_INCREMENT PRIMARY KEY,
      latitude DECIMAL(10,6) NOT NULL,
      longitude DECIMAL(10,6) NOT NULL,
      accuracy FLOAT DEFAULT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    if ($isJson) respond(["status"=>"success","user_id"=>$user_id]);
  }
} catch (Exception $e) {
  if ($isJson) respond(["status"=>"error","message"=>$e->getMessage()]);
}
?>
<!DOCTYPE html>
<html lang="th"><head>
<meta charset="utf-8"><title>สมัครสมาชิก</title>
<style>body{font-family:sans-serif;padding:20px} .card{max-width:420px;margin:auto;border:1px solid #eee;padding:18px;border-radius:8px}</style>
</head><body>
<div class="card">
  <h3>สมัครสมาชิก</h3>
  <form method="post">
    <label>ชื่อ-นามสกุล</label><br><input name="fullname" required><br><br>
    <label>เบอร์โทร</label><br><input name="phone" required><br><br>
    <label>รหัสผ่าน</label><br><input type="password" name="password" required><br><br>
    <button type="submit">สมัคร</button>
  </form>
  <p><a href="login.php">เข้าสู่ระบบ</a></p>
</div>
</body></html>
