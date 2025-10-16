<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$fullname = $_SESSION['fullname'] ?? 'ผู้ใช้';
?>
<!DOCTYPE html>
<html lang="th"><head>
<meta charset="utf-8"><title>แดชบอร์ด</title>
<style>body{font-family:sans-serif;padding:20px} .card{max-width:720px;margin:auto;border:1px solid #eee;padding:18px;border-radius:8px}</style>
</head><body>
<div class="card">
  <h2>สวัสดี, <?= htmlspecialchars($fullname) ?></h2>
  <p>
    <a href="send_gps.html">📡 ส่งพิกัด (เว็บ)</a><br>
    <a href="map_ll.php">🗺️ ดูผู้ใช้ทั้งหมด</a><br>
    <a href="map_history.php">🚶‍♂️ เส้นทางย้อนหลังของฉัน</a><br>
    <a href="logout.php">ออกจากระบบ</a>
  </p>
</div>
</body></html>
