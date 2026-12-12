#ifndef SIMBANA_CONFIG_H
#define SIMBANA_CONFIG_H

#include <Arduino.h>

// ============================================================================
// 1. IDENTITAS PERANGKAT & ENDPOINT SERVER
// ============================================================================
// Ganti DEVICE_UUID sesuai UUID node yang terdaftar di dashboard SIMBANA Anda
const char* DEVICE_UUID = "SIMBANA-NODE-001";

// Sesuaikan URL backend Laravel Anda:
// - Lokal : "http://192.168.1.100:8000/api/v1"
// - Domain: "https://simbana.munn.web.id/api/v1"
const char* BACKEND_BASE_URL = "https://simbana.munn.web.id/api/v1";

// ============================================================================
// 2. PEMETAAN PIN HARDWARE RESMI (NodeMCU ESP8266)
// ============================================================================
// MPU-6050 & OLED 0.91" 128x32 (I2C Bus) -> SCL: D1 (GPIO5), SDA: D2 (GPIO4)
#define PIN_I2C_SCL     D1
#define PIN_I2C_SDA     D2
const uint8_t MPU_ADDR  = 0x68;
#define OLED_ADDR       0x3C
#define OLED_WIDTH      128
#define OLED_HEIGHT     32

#define PIN_FLAME       D5   // Flame Sensor 3-pin DO (Active LOW)
#define PIN_GAS_DO      D7   // MQ-2 Gas Sensor DO (Active LOW, VCC ke VIN 5V)
#define PIN_WATER_AO    A0   // Water Level Sensor AO (Analog 0.0 - 4.0 cm)
#define PIN_BUZZER      D6   // Active Piezo Buzzer 5V (+ ke D6, - ke GND)
#define PIN_LED_EXT     D4   // LED Eksternal + Resistor 200 Ohm (Active HIGH ke GND)

// ============================================================================
// 3. AMBANG BATAS (THRESHOLDS) & KALIBRASI SENSOR
// ============================================================================
const float THRESHOLD_GEMPA_G_FORCE = 0.031; // Ambang batas getaran responsif (G-Force)
const float THRESHOLD_BANJIR_CM     = 2.50; // Batas bahaya ketinggian air (cm)

// Kalibrasi ADC Water Level (0 - 1023) -> 0.0 s/d 4.0 cm
// Catatan: Sesuaikan nilai WATER_ADC_DRY & WATER_ADC_MAX saat uji celup di Serial Monitor
const int   WATER_ADC_DRY  = 50;   // Nilai ADC saat sensor kering (di bawah ini dianggap 0.0 cm)
const int   WATER_ADC_MAX  = 720;  // Nilai ADC saat tercelup penuh (4.0 cm)
const float WATER_MAX_CM   = 4.0;

// Interval pengiriman data & auto-recovery I2C
const unsigned long TELEMETRY_INTERVAL = 2000; // Kirim tiap 2 detik
const unsigned long I2C_RETRY_INTERVAL = 3000; // Coba reconnect MPU6050 tiap 3 detik

// ============================================================================
// 4. STRUKTUR DATA TELEMETRI & SELF-DIAGNOSTIC
// ============================================================================
struct SensorData {
  float gempa_g_force;
  bool  api_detected;
  bool  gas_detected;
  float water_level_cm;
  bool  flood_detected;
  bool  is_emergency;

  // Status Kesehatan Fisik Sensor
  bool  sensor_mpu_ok;
  bool  sensor_flame_ok;
  bool  sensor_mq2_ok;
  bool  sensor_flood_ok;
};

#endif
