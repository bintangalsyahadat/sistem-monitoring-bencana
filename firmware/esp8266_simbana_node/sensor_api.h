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
 * Probe fisik dinamis: Mengetes apakah modul Flame Sensor terpasang.
 * Modul sensor memiliki resistor pull-up 10k pada pin DO.
 * Jika pin kosong (tanpa sensor), muatan buangan tetap LOW.
 * Jika modul terhubung, pull-up modul langsung menarik pin ke HIGH dalam <1us.
 */
inline bool probeApiHardware() {
  pinMode(PIN_FLAME, OUTPUT);
  digitalWrite(PIN_FLAME, LOW);
  delayMicroseconds(20);
  pinMode(PIN_FLAME, INPUT);
  delayMicroseconds(50);
  int probeState = digitalRead(PIN_FLAME);
  pinMode(PIN_FLAME, INPUT_PULLUP); // Kembalikan ke mode normal
  return (probeState == HIGH);
}

/**
 * Membaca status nyala api dari Flame Sensor (Active LOW saat api terdeteksi).
 * Status kesehatan sensor (sensor_flame_ok) dideteksi secara dinamis tiap loop:
 * - Jika DO == LOW dengan INPUT_PULLUP, pasti ada modul aktif yang menarik pin ke LOW (Api terdeteksi + ONLINE).
 * - Jika DO == HIGH, lakukan probe untuk membedakan modul terpasang (pull-up 10k) vs pin kosong.
 */
inline bool readApi(SensorData& data) {
  pinMode(PIN_FLAME, INPUT_PULLUP);
  int flameState = digitalRead(PIN_FLAME);

  if (flameState == LOW) {
    data.sensor_flame_ok = true;
    return true; // Nyala api terdeteksi!
  }

  data.sensor_flame_ok = probeApiHardware();
  return false;
}

#endif
