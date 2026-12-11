#ifndef SIMBANA_SENSOR_BANJIR_H
#define SIMBANA_SENSOR_BANJIR_H

#include "config.h"

/**
 * Membaca ketinggian air analog dari Water Level Sensor pada pin A0 (ADC0).
 * Menggunakan multi-sample anti-noise filter:
 * - Status sensor_flood_ok = true (ONLINE) selama sinyal stabil (baik kering 0.0 cm maupun basah).
 * - Jika terjadi fluktuasi noise ekstrem (> 150 ADC delta), pembacaan ditolak (OFFLINE / 0.0 cm).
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

  // Uji Integritas Sinyal: tolak hanya jika fluktuasi noise sangat liar
  if ((maxVal - minVal) > 150) {
    data.sensor_flood_ok = false;
    return 0.0;
  }

  // Sinyal stabil -> sensor siap / ONLINE (terlepas dari kering atau ada air)
  data.sensor_flood_ok = true;
  int avgADC = sum / 5;

  if (avgADC <= WATER_ADC_DRY) {
    return 0.0; // Kering (aman, tidak ada genangan)
  }

  int clamped = constrain(avgADC, WATER_ADC_DRY, WATER_ADC_MAX);
  float depthCm = ((float)(clamped - WATER_ADC_DRY) / (float)(WATER_ADC_MAX - WATER_ADC_DRY)) * WATER_MAX_CM;

  // Pembulatan 1 angka di belakang koma
  return roundf(depthCm * 10.0) / 10.0;
}

#endif
