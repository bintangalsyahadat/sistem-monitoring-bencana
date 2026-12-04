# 🛡️ SIMBANA - Sistem Informasi Monitoring Bencana Terpadu

> **Platform Early Warning System (EWS) Berbasis IoT & Web Dashboard Real-Time**  
> Monitoring 4 Potensi Bahaya (Gempa, Api, Gas, Banjir) dengan NodeMCU ESP8266 & Laravel 12.  
> 📖 **Manual Book:** [Buka Panduan Pengguna (Google Docs)](https://docs.google.com/document/d/1uAaZF2TFAp0gClquEyMuqzjVA_ndVS5dMGLOGxRv1FU/edit?usp=sharing)

---

## 📋 Tentang Proyek

**SIMBANA** (*Sistem Informasi Monitoring Bencana Terpadu*) adalah platform peringatan dini kebencanaan multirisk *real-time* berbasis **Internet of Things (IoT)** dan aplikasi web (Laravel 12 + MySQL). Setiap pengguna terdaftar dapat mendaftarkan, memantau, dan membagikan akses node EWS miliknya secara dinamis.

Sistem memantau **4 potensi ancaman bencana** secara terpisah pada setiap node:

1. 🌋 **Gempa Bumi:** Akselerasi getaran 3-axis ($G$-Force) menggunakan **MPU-6050** via bus **I2C** (`D1` SCL, `D2` SDA).
2. 🔥 **Kebakaran / Api:** Deteksi nyala api optik inframerah menggunakan **Flame Sensor 3-Pin** (`DO` di `D5`).
3. 💨 **Kebocoran Gas & Asap:** Deteksi gas mudah terbakar/asap menggunakan **MQ-2 Gas Sensor** (`DO` di `D7`, kalibrasi trimpot, daya `VIN 5V`).
4. 🌊 **Banjir / Genangan Air:** Pengukuran ketinggian air kontinu (`0.0 – 4.0 cm`, batas bahaya `2.5 cm`) menggunakan **Water Level Sensor** (`AO` di pin analog `A0`).

---

## 🚀 Fitur Utama

### 📊 Pusat Komando & Monitoring Real-Time (`/dashboard`)
- **Isolasi Data Per-Akun:** Setiap akun hanya memantau node milik sendiri atau node yang dibagikan kepadanya (`Device::accessibleBy`).
- **Live Telemetry Polling (2.5 Detik):** Pembaruan data 4 sensor secara otomatis tanpa *reload* halaman (`GET /telemetry/live-all`), lengkap dengan status jujur **ONLINE** / **OFFLINE** (jika tidak ada data masuk > 30 detik).
- **Visualisasi Level Air & Peta Spasial GIS:** Tabung indikator ketinggian air per node (`0.0 – 4.0 cm`) serta peta interaktif **Leaflet.js** (*Auto-Pan & Zoom*).
- **Alarm Lokal *Fail-Safe*:** **Active Piezo Buzzer 5V** (`D6`) dan **LED Eksternal + Resistor 200 Ω** (`D4`) otomatis aktif di lokasi saat bahaya terdeteksi, meskipun internet terputus.

### 🧪 Mode Simulasi Interaktif (`/demo`)
- Lingkungan presentasi terpisah (5 node simulasi) yang dilengkapi **Panel Skenario Bahaya** (*Aman*, *Gempa 0.92 G*, *Api Terdeteksi*, *Gas Bocor*, *Banjir 3.4 cm*, *Bahaya Ganda*, dan *Semua Offline*) untuk demonstrasi tanpa alat fisik aktif.

### 👥 Manajemen Node & Berbagi Akses (`/devices`, `/device-logs`)
- **Registrasi Node Mandiri:** Penambahan perangkat fisik berdasarkan `Device UUID` unik, lokasi gedung, dan koordinat GPS.
- **Share Device Access:** Pemilik (*Owner*) dapat membagikan akses pemantauan node kepada pengguna lain (`Viewer` / `Operator`) melalui email.
- **Log Insiden Per-User (`/device-logs`):** Riwayat insiden otomatis saat sensor melampaui batas aman, terisolasi per perangkat yang diakses pengguna dan dapat diekspor.

---

## 🔌 Pemetaan Pin Hardware (NodeMCU ESP8266)

Kode firmware modular tersedia di [`firmware/esp8266_simbana_node/`](firmware/esp8266_simbana_node/):

| Komponen | Pin NodeMCU | Tipe Sinyal | Keterangan |
| :--- | :--- | :--- | :--- |
| **MPU-6050 (Gempa)** | `D1` (SCL), `D2` (SDA) | Digital I2C | Mengukur deviasi getaran ($G$-Force) |
| **Flame Sensor 3-Pin (Api)** | `D5` | Digital Out (`DO`) | *Active LOW* saat mendeteksi api |
| **MQ-2 Gas Sensor** | `D7` | Digital Out (`DO`) | *Active LOW* saat melewati batas trimpot (**VCC ke `VIN 5V`**) |
| **Water Level (Banjir)** | `A0` | Analog Out (`AO`) | Satu-satunya pin ADC ESP8266 (`0.0 – 4.0 cm`) |
| **Active Piezo Buzzer 5V** | `D6` | Digital Out | Sirene alarm lokal *fail-safe* |
| **LED Eksternal + 200 Ω** | `D4` | Digital Out | Indikator bahaya eksternal (`D4` → `200 Ω` → `+ LED -` → `GND`) |

> Lihat detail pustaka Arduino IDE dan petunjuk upload di [`firmware/README.md`](firmware/README.md).

---

## 📦 Panduan Instalasi & Menjalankan Proyek

### 1. Prasyarat Sistem
- **PHP >= 8.2**
- **Composer >= 2.x**
- **MySQL / MariaDB**
*(Aplikasi menggunakan Tailwind CSS & Font Awesome via CDN, sehingga tidak memerlukan proses build Node.js/Vite untuk dijalankan).*

### 2. Kloning & Instalasi Dependensi
```bash
cp .env.example .env
composer install
```

### 3. Konfigurasi Database & Migrasi
Sesuaikan koneksi database di `.env`:
```env
APP_NAME=SIMBANA
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simbana_db
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan generate key, migrasi, seeder, dan storage link:
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 4. Menjalankan Server Lokal
```bash
# Gunakan --host=0.0.0.0 agar dapat diakses oleh ESP8266 dalam 1 jaringan Wi-Fi
php artisan serve --host=0.0.0.0 --port=8000
```
Akses aplikasi melalui browser di `http://localhost:8000`.

### 5. Akun Default (Hasil Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| **User Demo** | `demo@simbana.id` | `password123` |
| **User Demo 2** | `demo2@simbana.id` | `password123` |

---

## 📡 Dokumentasi Endpoint REST API Telemetri

| Method | Endpoint | Fungsi |
| :---: | :--- | :--- |
| `POST` | `/api/v1/devices/{uuid}/data` | Menerima payload JSON telemetri 4 sensor dari ESP8266 |
| `GET` | `/api/v1/devices/{uuid}/telemetry` | Mengambil snapshot telemetri terbaru untuk satu perangkat |
| `GET` | `/telemetry/live-all` | Polling real-time seluruh node yang diakses user (*session auth*) |
| `GET` | `/api/v1/status` | Memeriksa status layanan server SIMBANA |

---

## 👥 Tim Pengembang & Kontributor
Proyek ini dikembangkan sebagai bagian dari **Capstone Project Program Studi Sistem Informasi**.

---

## 📖 Dokumentasi & Manual Book
Panduan lengkap penggunaan sistem (mulai dari skema wiring komponen, instalasi firmware ESP8266, konfigurasi Wi-Fi, hingga panduan penggunaan web dashboard & mode demo) tersedia pada dokumen Manual Book resmi berikut:
- **Manual Book SIMBANA (Google Docs):** [Buka Dokumen Manual Book](https://docs.google.com/document/d/1uAaZF2TFAp0gClquEyMuqzjVA_ndVS5dMGLOGxRv1FU/edit?usp=sharing)

---

## 📄 Acknowledgement & Referensi
Sistem informasi ini dikembangkan lebih lanjut (*upgraded baseline*) dari arsitektur proyek monitoring gempa sebelumnya:
- **Basis Repositori Acuan:** [dkrpl/Monitoring-Gempa](https://github.com/dkrpl/Monitoring-Gempa) (SIPEGA)
- **Peningkatan (*Novelty*):** Ekspansi menjadi platform **Monitoring Bencana Multi-Hazard Multi-User** (Gempa MPU-6050, Api Flame DO, Gas MQ-2 DO, Banjir Water Level A0), firmware modular + *WiFiManager* (`SIMBANA-SETUP-AP`), serta kolaborasi *Device Access Sharing*.

---

## 📝 Lisensi
Proyek ini dilindungi di bawah lisensi [MIT License](LICENSE).
