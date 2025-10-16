<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$me = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>🚶‍♂️ เส้นทางย้อนหลัง</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<style>
body{font-family:sans-serif;text-align:center;background:#f5f7fa}
#map{height:70vh;width:92%;margin:16px auto;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,.08)}
.btn{padding:8px 14px;border:none;border-radius:6px;background:#27ae60;color:#fff;cursor:pointer}
.row{margin:10px auto}
input{padding:6px 8px;margin:4px}
</style>
</head>
<body>
<h2>🚶‍♂️ เส้นทางย้อนหลังของฉัน</h2>
<button class="btn" onclick="location.href='user_dashboard.php'">⬅ กลับแดชบอร์ด</button>

<div class="row">
  <label>เริ่มต้น:</label>
  <input type="datetime-local" id="start">
  <label>ถึง:</label>
  <input type="datetime-local" id="end">
  <button class="btn" onclick="loadHistory()">ดูช่วงนี้</button>
</div>

<div id="map"></div>
<h3 id="distance">ระยะทางรวม: - km</h3>

<script>
const uid = <?= (int)$me ?>;
const map = L.map('map').setView([13.736,100.523], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: 'OSM' }).addTo(map);

let layerLine=null, startM=null, endM=null;

function hav(a,b){
  const R=6371e3, toRad=x=>x*Math.PI/180;
  const φ1=toRad(a[0]), φ2=toRad(b[0]);
  const dφ=toRad(b[0]-a[0]), dλ=toRad(b[1]-a[1]);
  const x=Math.sin(dφ/2)**2 + Math.cos(φ1)*Math.cos(φ2)*Math.sin(dλ/2)**2;
  return R*2*Math.atan2(Math.sqrt(x),Math.sqrt(1-x));
}

async function loadHistory(){
  const s=document.getElementById('start').value;
  const e=document.getElementById('end').value;
  if(!s || !e){ alert('กรุณาเลือกเวลาเริ่มต้นและสิ้นสุด'); return; }

  const url=`get_history.php?user_id=${uid}&start=${encodeURIComponent(s)}&end=${encodeURIComponent(e)}`;
  const res=await fetch(url);
  const data=await res.json();

  if(layerLine){ map.removeLayer(layerLine); layerLine=null; }
  if(startM){ map.removeLayer(startM); startM=null; }
  if(endM){ map.removeLayer(endM); endM=null; }

  if(!data.length){ alert('ยังไม่มีข้อมูลในช่วงเวลานี้'); document.getElementById('distance').innerText='ระยะทางรวม: 0.00 km'; return; }

  const pts=data.map(p=>[parseFloat(p.latitude),parseFloat(p.longitude)]);
  layerLine=L.polyline(pts,{color:'blue'}).addTo(map);
  startM=L.marker(pts[0]).addTo(map).bindPopup('เริ่มต้น');
  endM=L.marker(pts[pts.length-1]).addTo(map).bindPopup('ล่าสุด');
  map.fitBounds(layerLine.getBounds().pad(0.2));

  let total=0;
  for(let i=1;i<pts.length;i++) total+=hav(pts[i-1],pts[i]);
  document.getElementById('distance').innerText='ระยะทางรวม: '+(total/1000).toFixed(2)+' km';
}
</script>
</body>
</html>
