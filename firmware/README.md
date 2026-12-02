# 🔌 Dokumentasi Firmware SIMBANA (IoT Hardware Node)

Direktori ini berisi seluruh kode program mikrokontroler (*firmware*) untuk unit instrumen node pendeteksi bencana **SIMBANA**.

---

## 📁 Struktur Direktori Firmware

```text
firmware/
├── esp8266_simbana_node/                  <-- Node Utama (Wajib / Digunakan saat ini)
│   ├── esp8266_simbana_node.ino           <-- Sketch utama (setup, loop, WiFiManager, HTTP POST)
│   ├── config.h                           <-- Konfigurasi pin, UUID, URL server, & threshold
│   ├── sensor_gempa.h                     <-- Modul MPU-6050 (I2C D1/D2)
│   ├── sensor_api.h                       <-- Modul Flame Sensor 3-Pin (DO D5)
│   ├── sensor_gas.h                       <-- Modul MQ-2 Gas Sensor (DO D7)
│   ├── sensor_banjir.h                    <-- Modul Water Level Analog (AO A0, 0.0 - 4.0 cm)
│   └── alarm_local.h                      <-- Kontrol Buzzer 5V (D6) & LED Eksternal 200Ω (D4)
│
└── esp32_backup_node/                     <-- Node Cadangan (Arsip / Alternatif ESP32)
    └── esp32_backup_node.ino
```

> ⚠️ **Aturan Arduino IDE:**
> Arduino IDE mewajibkan file `.ino` utama berada di dalam folder yang bernama **persis sama** (`esp8266_simbana_node/`). Seluruh file `.h` di dalamnya otomatis terbuka sebagai tab saat `.ino` dibuka.

---

## ⚙️ Spesifikasi Node Utama (`esp8266_simbana_node`)

### 1. Board & Lingkungan Pengembangan
* **Target Board:** NodeMCU 1.0 (ESP-12E Module) / ESP8266 Generic
* **IDE:** Arduino IDE (v2.x) atau VS Code + PlatformIO
* **Baud Rate Serial Monitor:** `115200`

### 2. Pemetaan Pinout Sensor & Aktuator
| Komponen / Sensor | Pin NodeMCU | GPIO ESP8266 | Tipe Sinyal | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **MPU-6050 (Gempa)** | **D1** (SCL)<br>**D2** (SDA) | GPIO5<br>GPIO4 | Digital I2C | Membaca guncangan 3-axis ($G$-Force) |
| **Flame Sensor 3-Pin (Api)** | **D5** | GPIO14 | Digital Out (DO) | Active LOW saat terdeteksi lidah api |
| **MQ-2 Gas Sensor** | **D7** | GPIO13 | Digital Out (DO) | Active LOW saat gas/asap melewati trimpot (**VCC wajib ke VIN 5V**) |
| **Water Level (Banjir)** | **A0** | ADC0 | Analog Out (AO) | Mengukur ketinggian air kontinu `0.0 – 4.0 cm` |
| **Active Piezo Buzzer 5V** | **D6** | GPIO12 | Digital Out | Sirene alarm lokal otomatis (*fail-safe*) |
| **LED Eksternal + 200 Ω** | **D4** | GPIO2 | Digital Out | Indikator bahaya eksternal (`D4` → `200 Ω` → `+ LED -` → `GND`) |

### 3. Pustaka (*Libraries*) yang Diperlukan
1. **`ESP8266WiFi`**, **`ESP8266HTTPClient`**, **`WiFiClientSecure`** (Bawaan ESP8266 Core)
2. **`WiFiManager`** (oleh *tzapu*) — Untuk *Captive Portal* (`SIMBANA-SETUP-AP`) tanpa hardcode Wi-Fi
3. **`ArduinoJson`** (oleh *Benoit Blanchon*) — Versi 6.x atau 7.x
4. **`Wire`** (Bawaan Arduino/ESP8266) — Untuk komunikasi I2C MPU-6050
