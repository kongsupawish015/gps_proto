<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"><title>🗺️ ผู้ใช้ทั้งหมด</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<style>
body{font-family:sans-serif;text-align:center;background:#f5f7fa}
#map{height:80vh;width:92%;margin:16px auto;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,.08)}
.btn{padding:8px 14px;border:none;border-radius:6px;background:#6c757d;color:#fff;cursor:pointer}
</style>
</head>
<body>
<h2>👥 ตำแหน่งล่าสุดของผู้ใช้ทั้งหมด</h2>
<button class="btn" onclick="location.href='user_dashboard.php'">⬅ กลับแดชบอร์ด</button>
<div id="map"></div>
<script>
const map=L.map('map').setView([13.736,100.523],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'OSM'}).addTo(map);
let markers={};

async function refresh(){
  const res=await fetch('api_get_latest_all.php');
  const data=await res.json();
  data.forEach(u=>{
    const lat=parseFloat(u.latitude), lon=parseFloat(u.longitude);
    if(!lat || !lon) return;
    const html=`<b>${u.fullname}</b><br>📞 ${u.phone}<br>🌍 ${lat.toFixed(6)}, ${lon.toFixed(6)}<br>🎯 ±${(u.accuracy??0)} m<br>🕒 ${u.created_at}`;
    if(markers[u.id]) markers[u.id].setLatLng([lat,lon]).setPopupContent(html);
    else markers[u.id]=L.marker([lat,lon]).addTo(map).bindPopup(html);
  });
}
setInterval(refresh,5000); refresh();
</script>
</body></html>
