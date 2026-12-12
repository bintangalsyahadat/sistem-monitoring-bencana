/**
 * ============================================================================
 * PROYEK CAPSTONE: SIMBANA (Sistem Informasi Monitoring Bencana Terpadu)
 * Target Hardware : NodeMCU ESP8266 (ESP-12E Module)
 * Arsitektur      : Modular Per-Sensor (.h headers)
 *
 * PEMETAAN PIN HARDWARE RESMI:
 * - Gempa  : MPU-6050 (I2C)     -> SCL: D1 (GPIO5), SDA: D2 (GPIO4)
 * - Api    : Flame Sensor 3-Pin -> DO : D5 (GPIO14)
 * - Gas    : MQ-2 Gas Sensor    -> DO : D7 (GPIO13), VCC ke VIN (5V)
 * - Banjir : Water Level Sensor -> AO : A0 (ADC0, 0.0 - 4.0 cm)
 * - Sirene : Active Piezo 5V    -> +  : D6 (GPIO12)
 * - LED    : LED Eksternal 200Ω -> +  : D4 (GPIO2, Active HIGH ke GND)
 * ============================================================================
 */

#include <ESP8266WiFi.h>
#include <ESP8266WebServer.h>
#include <DNSServer.h>
#include <WiFiManager.h>          // Captive Portal (bebas hardcode WiFi)
#include <ESP8266HTTPClient.h>
#include <WiFiClientSecure.h>
#include <ArduinoJson.h>          // Version 6.x / 7.x

#include "config.h"
#include "sensor_gempa.h"
#include "sensor_api.h"
#include "sensor_gas.h"
#include "sensor_banjir.h"
#include "alarm_local.h"
#include "display_oled.h"

SensorData currentData;
unsigned long lastTelemetryTime = 0;

// Objek HTTP persistent dengan Connection Keep-Alive (Mendukung HTTPS produksi & HTTP lokal)
WiFiClient plainClient;
WiFiClientSecure secureClient;
HTTPClient http;
bool secureClientConfigured = false;
bool httpConnected = false;

void sendTelemetryToServer() {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[HTTP] Wi-Fi terputus, lewati pengiriman server.");
    if (httpConnected) {
      http.end();
      httpConnected = false;
    }
    return;
  }

  String endpoint = String(BACKEND_BASE_URL) + "/devices/" + String(DEVICE_UUID) + "/data";
  bool isHttps = endpoint.startsWith("https://");

  if (isHttps && !secureClientConfigured) {
    secureClient.setInsecure();
    secureClient.setBufferSizes(1024, 512); // PENTING: Mencegah out-of-memory TLS di ESP8266
    secureClientConfigured = true;
  }

  if (!httpConnected) {
    http.setReuse(true); // Aktifkan HTTP Keep-Alive untuk reuse koneksi
    http.setTimeout(3500);
    httpConnected = isHttps
      ? http.begin(secureClient, endpoint)
      : http.begin(plainClient, endpoint);
  }

  if (httpConnected) {
    http.addHeader("Content-Type", "application/json");
    http.addHeader("Accept", "application/json");
    http.addHeader("Connection", "keep-alive");

    StaticJsonDocument<512> doc;
    doc["vibration"]      = currentData.gempa_g_force;
    doc["api"]            = currentData.api_detected ? 1 : 0;
    doc["gas_detected"]   = currentData.gas_detected ? 1 : 0;
    doc["gas_ppm"]        = currentData.gas_detected ? 700 : 100; // Kompatibilitas dashboard
    doc["water_level_cm"] = currentData.water_level_cm;
    doc["flood"]          = currentData.flood_detected ? 1 : 0;
    doc["emergency"]      = currentData.is_emergency ? 1 : 0;
    doc["rssi"]           = WiFi.RSSI();

    JsonObject health = doc.createNestedObject("sensor_health");
    health["mpu6050"] = currentData.sensor_mpu_ok;
    health["flame"]   = currentData.sensor_flame_ok;
    health["mq2"]     = currentData.sensor_mq2_ok;
    health["flood"]   = currentData.sensor_flood_ok;

    String requestBody;
    serializeJson(doc, requestBody);

    unsigned long t0 = millis();
    int httpCode = http.POST(requestBody);
    unsigned long duration = millis() - t0;

    if (httpCode > 0) {
      Serial.printf("[HTTP POST] %d OK (%lu ms)\n", httpCode, duration);
    } else {
      Serial.printf("[HTTP POST] Gagal: %s (Reconnecting socket...)\n", http.errorToString(httpCode).c_str());
      http.end();
      httpConnected = false;
    }
  }
}

void setup() {
  system_update_cpu_freq(160); // Naikkan clock CPU ke 160MHz agar proses enkripsi SSL jauh lebih cepat
  Serial.begin(115200);
  delay(500);
  Serial.println("\n\n==========================================");
  Serial.println("  SIMBANA - IoT Multi-Hazard Node v2.1    ");
  Serial.println("  (Modular Sensors + A0 Water Level cm)   ");
  Serial.println("==========================================");

  initApiSensor();
  initGasSensor();
  initAlarm();
  initOLED();
  currentData.sensor_mpu_ok = initMPU6050();

  // --------------------------------------------------------------------------
  // FITUR RESET WI-FI DENGAN TOMBOL FISIK FLASH (GPIO 0):
  // Jika tombol FLASH ditekan saat NodeMCU dinyalakan, Wi-Fi otomatis direset!
  // --------------------------------------------------------------------------
  pinMode(0, INPUT_PULLUP);
  if (digitalRead(0) == LOW) {
    Serial.println("\n[WIFI RESET] Tombol FLASH terdeteksi! Menghapus data Wi-Fi...");
    WiFiManager wm;
    wm.resetSettings();
    for (int i = 0; i < 3; i++) {
      digitalWrite(PIN_LED_EXT, HIGH); delay(100);
      digitalWrite(PIN_LED_EXT, LOW); delay(100);
    }
    Serial.println("[WIFI RESET] Berhasil direset! Membuka kembali hotspot SIMBANA-SETUP-AP...");
  }

  WiFiManager wm;
  Serial.println("[WIFI] Memulai koneksi Wi-Fi...");
  showOledWifiSetup();

  if (!wm.autoConnect("SIMBANA-SETUP-AP")) {
    Serial.println("[WIFI] Gagal terhubung dan timeout. Me-restart ESP8266...");
    delay(2000);
    ESP.restart();
  }

  Serial.println("[WIFI] Terhubung dengan Sukses!");
  Serial.print("[WIFI] IP Address: ");
  Serial.println(WiFi.localIP());
}

void loop() {
  // Tombol Fisik FLASH (GPIO 0): Tekan dan tahan 3 detik untuk reset Wi-Fi kapan saja
  if (digitalRead(0) == LOW) {
    unsigned long pressStart = millis();
    while (digitalRead(0) == LOW) {
      delay(50);
      if (millis() - pressStart >= 3000) {
        Serial.println("\n[WIFI RESET] Tombol FLASH ditahan 3 detik! Menghapus data Wi-Fi...");
        WiFiManager wm;
        wm.resetSettings();
        digitalWrite(PIN_BUZZER, HIGH);
        delay(400);
        digitalWrite(PIN_BUZZER, LOW);
        ESP.restart();
      }
    }
  }

  // 1. Akuisisi Data dari 4 Modul Sensor
  currentData.gempa_g_force  = readGempa(currentData);
  currentData.api_detected   = readApi(currentData);
  currentData.gas_detected   = readGasDetected(currentData);
  currentData.water_level_cm = readBanjirCm(currentData);

  // 2. Evaluasi Alarm Lokal Mandiri (Buzzer D6 & LED D4)
  evaluateLocalAlarm(currentData);

  // 2b. Perbarui Tampilan OLED Lokal (128x32 I2C)
  updateOLED(currentData);

  // 3. Transmisi Data Berkala ke Server Laravel
  unsigned long currentMillis = millis();
  if (currentMillis - lastTelemetryTime >= TELEMETRY_INTERVAL) {
    lastTelemetryTime = currentMillis;

    Serial.printf("[SENSOR LIVE] Gempa: %.3f G | Api: %d | Gas: %d | Banjir: %.1f cm | Alarm: %s\n",
                  currentData.gempa_g_force,
                  currentData.api_detected ? 1 : 0,
                  currentData.gas_detected ? 1 : 0,
                  currentData.water_level_cm,
                  currentData.is_emergency ? "BAHAYA (AKTIF!)" : "AMAN");

    Serial.printf("[DIAGNOSTIK] MPU-6050: %s | Flame: %s | MQ-2: %s | Water: %s\n",
                  currentData.sensor_mpu_ok ? "ONLINE" : "OFFLINE",
                  currentData.sensor_flame_ok ? "ONLINE" : "OFFLINE",
                  currentData.sensor_mq2_ok ? "ONLINE" : "OFFLINE",
                  currentData.sensor_flood_ok ? "ONLINE" : "OFFLINE");

    sendTelemetryToServer();
  }

  delay(200);
}
