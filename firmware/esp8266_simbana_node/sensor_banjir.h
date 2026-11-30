#ifndef SIMBANA_SENSOR_BANJIR_H
#define SIMBANA_SENSOR_BANJIR_H

#include "config.h"

/**
 * Membaca ketinggian air analog dari Water Level Sensor pada pin A0 (ADC0).
 * Status kesehatan sensor (sensor_flood_ok) dideteksi secara dinamis:
 * Jika pin A0 kosong (tanpa kabel/sensor terpasang), pembacaan mendekati 0 mutlak.
 */
inline float readBanjirCm(SensorData& data) {
  int rawADC = analogRead(PIN_WATER_AO); // Rentang 0 - 1023

  // Diagnosa dinamis kehadiran sensor:
  // Pin kosong tanpa sensor membaca 0 mutlak.
  // Jika sensor dipasang dan mendeteksi air (> WATER_ADC_DRY), sensor otomatis OK.
  if (rawADC <= WATER_ADC_DRY) {
    data.sensor_flood_ok = (rawADC > 5); // Jika > 5 ADC, ada bias koneksi sensor terpasang
    return 0.0;
  }

  data.sensor_flood_ok = true;
  int clamped = constrain(rawADC, WATER_ADC_DRY, WATER_ADC_MAX);
  float depthCm = ((float)(clamped - WATER_ADC_DRY) / (float)(WATER_ADC_MAX - WATER_ADC_DRY)) * WATER_MAX_CM;

  // Pembulatan 1 angka di belakang koma
  return roundf(depthCm * 10.0) / 10.0;
}

#endif
