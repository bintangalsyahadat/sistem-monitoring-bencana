#ifndef DISPLAY_OLED_H
#define DISPLAY_OLED_H

#include <Wire.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>
#include <ESP8266WiFi.h>
#include "config.h"

// ============================================================================
// MODUL DISPLAY OLED 0.91" 128x32 I2C (SSD1306)
// Berbagi bus I2C (D1 SCL, D2 SDA) dengan MPU-6050 tanpa pin tambahan.
// Fail-safe: Jika OLED tidak terpasang, sistem tetap berjalan normal.
// ============================================================================

Adafruit_SSD1306 oledDisplay(OLED_WIDTH, OLED_HEIGHT, &Wire, -1);
bool oledReady = false;
unsigned long lastOledUpdate = 0;
bool lastOledEmergency = false;

inline bool initOLED() {
  Wire.begin(PIN_I2C_SDA, PIN_I2C_SCL);

  // Cek ketersediaan perangkat I2C di alamat OLED_ADDR (0x3C)
  Wire.beginTransmission(OLED_ADDR);
  if (Wire.endTransmission() != 0) {
    oledReady = false;
    Serial.println("[OLED] Tidak terdeteksi di I2C 0x3C (lanjut tanpa OLED)");
    return false;
  }

  if (!oledDisplay.begin(SSD1306_SWITCHCAPVCC, OLED_ADDR)) {
    oledReady = false;
    Serial.println("[OLED] Gagal inisialisasi SSD1306!");
    return false;
  }

  oledReady = true;
  oledDisplay.setRotation(2); // Putar tampilan 180 derajat sesuai posisi pemasangan
  oledDisplay.clearDisplay();
  oledDisplay.setTextColor(SSD1306_WHITE);
  oledDisplay.setTextSize(1);
  oledDisplay.setCursor(0, 4);
  oledDisplay.println(F("SIMBANA EWS NODE"));
  oledDisplay.setCursor(0, 18);
  oledDisplay.println(F("Inisialisasi sensor.."));
  oledDisplay.display();

  Serial.println("[OLED] SSD1306 128x32 siap (0x3C).");
  return true;
}

inline void showOledWifiSetup() {
  if (!oledReady) return;

  oledDisplay.clearDisplay();
  oledDisplay.setTextColor(SSD1306_WHITE);
  oledDisplay.setTextSize(1);
  oledDisplay.setCursor(0, 0);
  oledDisplay.println(F("SETUP WIFI AP:"));
  oledDisplay.setCursor(0, 11);
  oledDisplay.println(F("SIMBANA-SETUP-AP"));
  oledDisplay.setCursor(0, 22);
  oledDisplay.println(F("Buka: 192.168.4.1"));
  oledDisplay.display();
}

inline void updateOLED(const SensorData& data) {
  if (!oledReady) return;

  // Throttle refresh ~450ms kecuali saat status darurat berubah agar responsif
  unsigned long now = millis();
  if (data.is_emergency == lastOledEmergency && (now - lastOledUpdate < 450)) {
    return;
  }
  lastOledUpdate = now;
  lastOledEmergency = data.is_emergency;

  oledDisplay.clearDisplay();
  oledDisplay.setTextColor(SSD1306_WHITE);

  if (data.is_emergency) {
    bool isGempa  = data.sensor_mpu_ok && (data.gempa_g_force >= THRESHOLD_GEMPA_G_FORCE);
    bool isApi    = data.sensor_flame_ok && data.api_detected;
    bool isGas    = data.sensor_mq2_ok && data.gas_detected;
    bool isBanjir = data.sensor_flood_ok && (data.flood_detected || data.water_level_cm >= THRESHOLD_BANJIR_CM);

    String hazards = "";
    if (isGempa)  { if (hazards.length() > 0) hazards += "+"; hazards += "GEMPA"; }
    if (isApi)    { if (hazards.length() > 0) hazards += "+"; hazards += "API"; }
    if (isGas)    { if (hazards.length() > 0) hazards += "+"; hazards += "GAS"; }
    if (isBanjir) { if (hazards.length() > 0) hazards += "+"; hazards += "BANJIR"; }
    if (hazards.length() == 0) hazards = "BAHAYA";

    if (hazards.length() <= 8) {
      // 1-2 kata pendek: tampilkan besar (size 2) + detail nilai di baris bawah
      oledDisplay.setTextSize(2);
      oledDisplay.setCursor(0, 0);
      oledDisplay.print("!" + hazards + "!");

      oledDisplay.setTextSize(1);
      oledDisplay.setCursor(0, 22);
      if (isGempa) {
        oledDisplay.print("Getar: ");
        oledDisplay.print(data.gempa_g_force, 3);
        oledDisplay.print(" G");
      } else if (isBanjir) {
        oledDisplay.print("Air: ");
        oledDisplay.print(data.water_level_cm, 1);
        oledDisplay.print(" cm");
      } else if (isApi && isGas) {
        oledDisplay.print("API & GAS TERDETEKSI");
      } else if (isApi) {
        oledDisplay.print("NYALA API TERDETEKSI");
      } else if (isGas) {
        oledDisplay.print("KEBOCORAN GAS/ASAP");
      }
    } else {
      // Multi-bahaya bersamaan: tampilkan 3 baris rapi
      oledDisplay.setTextSize(1);
      oledDisplay.setCursor(0, 0);
      oledDisplay.println(F("!! BAHAYA GANDA !!"));
      oledDisplay.setCursor(0, 11);
      oledDisplay.println(hazards);
      oledDisplay.setCursor(0, 22);
      oledDisplay.print("G:");
      oledDisplay.print(data.gempa_g_force, 3);
      oledDisplay.print(" Air:");
      oledDisplay.print(data.water_level_cm, 1);
      oledDisplay.print("cm");
    }
  } else {
    // Mode Normal / Aman: 3 baris ringkas (maks 21 karakter/baris)
    oledDisplay.setTextSize(1);

    oledDisplay.setCursor(0, 0);
    if (WiFi.status() == WL_CONNECTED) {
      String ssid = WiFi.SSID();
      if (ssid.length() > 16) {
        ssid = ssid.substring(0, 15) + ".";
      }
      oledDisplay.print(F("WiFi:"));
      oledDisplay.print(ssid);
    } else {
      oledDisplay.print(F("WiFi: TERPUTUS"));
    }

    oledDisplay.setCursor(0, 11);
    oledDisplay.print(F("G:"));
    if (data.sensor_mpu_ok) {
      oledDisplay.print(data.gempa_g_force, 3);
      oledDisplay.print(F("G"));
    } else {
      oledDisplay.print(F("OFF"));
    }
    oledDisplay.print(F("  Air:"));
    if (data.sensor_flood_ok) {
      oledDisplay.print(data.water_level_cm, 1);
      oledDisplay.print(F("cm"));
    } else {
      oledDisplay.print(F("OFF"));
    }

    oledDisplay.setCursor(0, 22);
    oledDisplay.print(F("Api:"));
    oledDisplay.print(data.sensor_flame_ok ? F("AMAN") : F("OFF"));
    oledDisplay.print(F(" Gas:"));
    oledDisplay.print(data.sensor_mq2_ok ? F("AMAN") : F("OFF"));
  }

  oledDisplay.display();
}

#endif // DISPLAY_OLED_H
