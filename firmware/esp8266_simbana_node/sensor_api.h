#ifndef SIMBANA_SENSOR_API_H
#define SIMBANA_SENSOR_API_H

#include "config.h"

/**
 * Inisialisasi pin digital Flame Sensor 3-pin (DO -> D5).
 */
inline void initApiSensor() {
  pinMode(PIN_FLAME, INPUT_PULLUP);
}

/**
 * Membaca status nyala api dari Flame Sensor (Active LOW saat api terdeteksi).
 */
inline bool readApi(SensorData& data) {
  if (!SENSOR_ACTIVE_FLAME) {
    data.sensor_flame_ok = false;
    return false;
  }
  int flameState = digitalRead(PIN_FLAME);
  data.sensor_flame_ok = true;
  return (flameState == LOW);
}

#endif
