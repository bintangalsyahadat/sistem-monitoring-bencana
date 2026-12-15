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
 * Probe fisik dinamis: Mengetes apakah modul MQ-2 terpasang.
 * Komparator modul MQ-2 memiliki pull-up resistor pada pin DO.
 */
inline bool probeGasHardware() {
  pinMode(PIN_GAS_DO, OUTPUT);
  digitalWrite(PIN_GAS_DO, LOW);
  delayMicroseconds(20);
  pinMode(PIN_GAS_DO, INPUT);
  delayMicroseconds(50);
  int probeState = digitalRead(PIN_GAS_DO);
  pinMode(PIN_GAS_DO, INPUT_PULLUP); // Kembalikan ke mode normal
  return (probeState == HIGH);
}

/**
 * Membaca status kebocoran gas/asap dari pin komparator DO modul MQ-2.
 * Status kesehatan sensor (sensor_mq2_ok) dideteksi secara dinamis tiap loop:
 * - Jika DO == LOW dengan INPUT_PULLUP, pasti ada modul aktif yang menarik pin ke LOW (Gas terdeteksi + ONLINE).
 * - Jika DO == HIGH, lakukan probe untuk membedakan modul terpasang (pull-up 10k) vs pin kosong...
 */
inline bool readGasDetected(SensorData& data) {
  pinMode(PIN_GAS_DO, INPUT_PULLUP);
  int gasState = digitalRead(PIN_GAS_DO);

  if (gasState == LOW) {
    data.sensor_mq2_ok = true;
    return true; // Kebocoran gas/asap terdeteksi!
  }

  data.sensor_mq2_ok = probeGasHardware();
  return false;
}

#endif
