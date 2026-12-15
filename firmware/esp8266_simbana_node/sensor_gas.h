#ifndef SIMBANA_SENSOR_GAS_H
#define SIMBANA_SENSOR_GAS_H

#include "config.h"

/**
 * Inisialisasi pin digital MQ-2 Gas Sensor (DO -> D7, VCC -> VIN 5V).
 * DO aktif LOW: LOW = gas/asap terdeteksi, HIGH = bersih.
 */
inline void initGasSensor() {
  pinMode(PIN_GAS_DO, INPUT_PULLUP);
}

/**
 * Membaca status gas/asap dari pin komparator DO modul MQ-2.
 *
 * Jangan memakai DO sebagai "probe keberadaan sensor": DO berubah sesuai
 * konsentrasi gas (LOW saat gas), sehingga probe akan salah menyimpulkan
 * sensor lepas saat gas ada. Kabel terputus tidak bisa dipastikan dari DO
 * saja; sensor diasumsikan terpasang setelah inisialisasi.
 */
inline bool readGasDetected(SensorData& data) {
  int gasState = digitalRead(PIN_GAS_DO);

  // Sensor diasumsikan terpasang. DO tidak bisa membedakan "sensor lepas"
  // dari "sensor bersih" (keduanya bisa terbaca HIGH), jadi jangan set false
  // hanya karena DO HIGH.
  data.sensor_mq2_ok = true;

  // Jika modul MQ-2 Anda aktif HIGH (asap -> HIGH, bersih -> LOW),
  // ubah kondisi ini menjadi: return (gasState == HIGH);
  return (gasState == LOW);
}

#endif
