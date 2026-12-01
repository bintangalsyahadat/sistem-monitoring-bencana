#ifndef SIMBANA_SENSOR_BANJIR_H
#define SIMBANA_SENSOR_BANJIR_H

#include "config.h"

/**
 * Membaca ketinggian air analog dari Water Level Sensor pada pin A0 (ADC0).
 * Menggunakan multi-sample anti-noise filter untuk membedakan antara:
 * 1. Pin kosong/mengambang (terinduksi noise AC/gelombang Wi-Fi) -> Ditolak otomatis.
 * 2. Sensor air nyata yang terendam (tegangan DC konstan dan stabil).
 */
inline float readBanjirCm(SensorData& data) {
  // Ambil 5 sampel cepat untuk menguji stabilitas tegangan
  long sum = 0;
  int minVal = 1023, maxVal = 0;

  for (int i = 0; i < 5; i++) {
    int val = analogRead(PIN_WATER_AO);
    sum += val;
    if (val < minVal) minVal = val;
    if (val > maxVal) maxVal = val;
    delay(2);
  }

  // Uji Integritas Sinyal:
  // Pin kosong yang mengambang memiliki fluktuasi noise liar (> 80 ADC delta).
  // Sensor air riil memiliki impedansi stabil dengan delta fluktuasi kecil (< 30 ADC).
  if ((maxVal - minVal) > 70) {
    data.sensor_flood_ok = false;
    return 0.0;
  }

  int avgADC = sum / 5;

  // Jika sinyal di bawah ambang kering atau mendekati 0
  if (avgADC <= WATER_ADC_DRY) {
    data.sensor_flood_ok = false; // Belum ada air / sensor tidak aktif
    return 0.0;
  }

  // Sinyal stabil di atas ambang batas: Air nyata terdeteksi
  data.sensor_flood_ok = true;
  int clamped = constrain(avgADC, WATER_ADC_DRY, WATER_ADC_MAX);
  float depthCm = ((float)(clamped - WATER_ADC_DRY) / (float)(WATER_ADC_MAX - WATER_ADC_DRY)) * WATER_MAX_CM;

  // Pembulatan 1 angka di belakang koma
  return roundf(depthCm * 10.0) / 10.0;
}

#endif
