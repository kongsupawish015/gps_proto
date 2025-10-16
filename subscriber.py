import paho.mqtt.client as mqtt
import mysql.connector
import json

BROKER = "broker.hivemq.com"   # ถ้าใช้ Mosquitto ใน server ให้เป็น "localhost"
PORT   = 1883
TOPIC  = "supawit/gps"

db = mysql.connector.connect(
    host="localhost",
    user="root",  # แก้ตามจริง
    password="",  # แก้ตามจริง
    database="mqtt_gps"
)
cursor = db.cursor()

def ensure_table(user_id: int):
    table = f"gps_user_{user_id}"
    cursor.execute(f"""
        CREATE TABLE IF NOT EXISTS {table} (
          id INT AUTO_INCREMENT PRIMARY KEY,
          latitude DECIMAL(10,6) NOT NULL,
          longitude DECIMAL(10,6) NOT NULL,
          accuracy FLOAT DEFAULT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    """)
    return table

def on_message(client, userdata, msg):
    try:
        data = json.loads(msg.payload.decode())
        user_id = int(data.get("user_id"))
        lat = float(data.get("lat"))
        lon = float(data.get("lon"))
        acc = float(data.get("accuracy") or 0)

        table = ensure_table(user_id)
        cursor.execute(f"INSERT INTO {table} (latitude, longitude, accuracy) VALUES (%s,%s,%s)", (lat, lon, acc))
        db.commit()
        print(f"✅ saved: user {user_id} -> {lat},{lon} ±{acc}m")
    except Exception as e:
        print("❌ Error:", e)

client = mqtt.Client()
client.on_message = on_message
client.connect(BROKER, PORT)
client.subscribe(TOPIC)
print("📡 listening mqtt...")
client.loop_forever()
