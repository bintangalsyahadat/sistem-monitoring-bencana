#ifndef SIMBANA_SENSOR_BANJIR_H
#define SIMBANA_SENSOR_BANJIR_H

#include "config.h"

/**
 * Membaca ketinggian air analog dari Water Level Sensor pada pin A0 (ADC0).
 * Mengembalikan nilai terkalibrasi 0.0 - 4.0 cm.
 */
inline float readBanjirCm(SensorData& data) {
  if (!SENSOR_ACTIVE_WATER) {
    data.sensor_flood_ok = false;
    return 0.0;
  }
  int rawADC = analogRead(PIN_WATER_AO); // Rentang 0 - 1023
  data.sensor_flood_ok = true;

  if (rawADC <= WATER_ADC_DRY) {
    return 0.0;
  }

  int clamped = constrain(rawADC, WATER_ADC_DRY, WATER_ADC_MAX);
  float depthCm = ((float)(clamped - WATER_ADC_DRY) / (float)(WATER_ADC_MAX - WATER_ADC_DRY)) * WATER_MAX_CM;

  // Pembulatan 1 angka di belakang koma
  return roundf(depthCm * 10.0) / 10.0;
}

#endif
