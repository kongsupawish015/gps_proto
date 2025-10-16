<?php
session_start();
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

$phone    = trim($data['phone'] ?? '');
$password = trim($data['password'] ?? '');

if ($phone && $password) {
  $stmt = $conn->prepare("SELECT * FROM users WHERE phone=?");
  $stmt->execute([$phone]);
  $u = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($u && password_verify($password, $u['password'])) {
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['fullname'] = $u['fullname'];
    if ($isJson) respond(["status"=>"success","user_id"=>$u['id'],"fullname"=>$u['fullname']]);
    header("Location: user_dashboard.php"); exit;
  } else {
    if ($isJson) respond(["status"=>"error","message"=>"เบอร์โทรหรือรหัสผ่านไม่ถูกต้อง"]);
    $err = "เบอร์โทรหรือรหัสผ่านไม่ถูกต้อง";
  }
}
?>
<!DOCTYPE html>
<html lang="th"><head>
<meta charset="utf-8"><title>เข้าสู่ระบบ</title>
<style>body{font-family:sans-serif;padding:20px} .card{max-width:420px;margin:auto;border:1px solid #eee;padding:18px;border-radius:8px;color:#333}</style>
</head><body>
<div class="card">
  <h3>เข้าสู่ระบบ</h3>
  <?php if (!empty($err)) echo "<div style='color:red'>$err</div>"; ?>
  <form method="post">
    <label>เบอร์โทร</label><br><input name="phone" required><br><br>
    <label>รหัสผ่าน</label><br><input type="password" name="password" required><br><br>
    <button type="submit">เข้าสู่ระบบ</button>
  </form>
  <p><a href="register.php">สมัครสมาชิก</a></p>
</div>
</body></html>
