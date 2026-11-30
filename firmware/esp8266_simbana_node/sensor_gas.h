#ifndef SIMBANA_SENSOR_GAS_H
#define SIMBANA_SENSOR_GAS_H

#include "config.h"

/**
 * Inisialisasi pin digital MQ-2 Gas Sensor (DO -> D7, VCC -> VIN 5V).
 */
inline void initGasSensor() {
  pinMode(PIN_GAS_DO, INPUT_PULLUP);
}

/**
 * Membaca status kebocoran gas/asap dari pin komparator DO modul MQ-2.
 * Active LOW saat konsentrasi gas melebihi ambang batas trimpot.
 */
inline bool readGasDetected(SensorData& data) {
  if (!SENSOR_ACTIVE_MQ2) {
    data.sensor_mq2_ok = false;
    return false;
  }
  int gasState = digitalRead(PIN_GAS_DO);
  data.sensor_mq2_ok = true;
  return (gasState == LOW);
}

#endif
