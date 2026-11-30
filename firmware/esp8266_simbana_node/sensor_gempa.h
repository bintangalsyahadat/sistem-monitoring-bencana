#ifndef SIMBANA_SENSOR_GEMPA_H
#define SIMBANA_SENSOR_GEMPA_H

#include <Wire.h>
#include <math.h>
#include "config.h"

inline unsigned long lastI2cRetry = 0;

/**
 * Inisialisasi sensor akselerometer MPU-6050 via I2C (SDA = D2, SCL = D1).
 */
inline bool initMPU6050() {
  Wire.begin(PIN_I2C_SDA, PIN_I2C_SCL);
  Wire.beginTransmission(MPU_ADDR);
  byte error = Wire.endTransmission();

  if (error == 0) {
    Wire.beginTransmission(MPU_ADDR);
    Wire.write(0x6B); // Power Management 1 register
    Wire.write(0);    // Wake up MPU-6050
    Wire.endTransmission(true);
    Serial.println("[MPU6050] Inisialisasi I2C Berhasil.");
    return true;
  }

  Serial.printf("[MPU6050] Sensor tidak merespons di 0x68 (Error code: %d)\n", error);
  return false;
}

/**
 * Membaca percepatan getaran dinamis dalam satuan G-Force.
 * Dilengkapi auto-recovery jika kabel I2C sempat terlepas.
 */
inline float readGempa(SensorData& data) {
  Wire.beginTransmission(MPU_ADDR);
  if (Wire.endTransmission() != 0) {
    data.sensor_mpu_ok = false;

    if (millis() - lastI2cRetry >= I2C_RETRY_INTERVAL) {
      lastI2cRetry = millis();
      Serial.println("[MPU6050] Mencoba auto-reconnect I2C...");
      if (initMPU6050()) {
        data.sensor_mpu_ok = true;
      }
    }
    return 0.0;
  }

  data.sensor_mpu_ok = true;
  int16_t AcX, AcY, AcZ;

  Wire.beginTransmission(MPU_ADDR);
  Wire.write(0x3B);
  Wire.endTransmission(false);
  Wire.requestFrom((uint8_t)MPU_ADDR, (size_t)6, true);

  if (Wire.available() >= 6) {
    AcX = Wire.read() << 8 | Wire.read();
    AcY = Wire.read() << 8 | Wire.read();
    AcZ = Wire.read() << 8 | Wire.read();

    float ax = (float)AcX / 16384.0;
    float ay = (float)AcY / 16384.0;
    float az = (float)AcZ / 16384.0;

    // Vektor akselerasi total dikurangi gravitasi normal (1.0 G)
    float totalAcc = sqrt(ax * ax + ay * ay + az * az);
    return fabs(totalAcc - 1.0);
  }

  return 0.0;
}

#endif
