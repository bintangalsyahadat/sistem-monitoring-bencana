#ifndef SIMBANA_ALARM_LOCAL_H
#define SIMBANA_ALARM_LOCAL_H

#include "config.h"

/**
 * Inisialisasi aktuator lokal: Active Piezo Buzzer (D6) & LED Eksternal + 200 Ohm (D4).
 * Catatan: LED eksternal terhubung D4 -> Resistor 200 Ohm -> Anoda (+), Katoda (-) -> GND (Active HIGH).
 */
inline void initAlarm() {
  pinMode(PIN_BUZZER, OUTPUT);
  pinMode(PIN_LED_EXT, OUTPUT);

  // Self-test indikator lokal (150ms): Buzzer beep 1x & LED berkedip saat pertama nyala
  digitalWrite(PIN_BUZZER, HIGH);
  digitalWrite(PIN_LED_EXT, HIGH);
  delay(150);
  digitalWrite(PIN_BUZZER, LOW);
  digitalWrite(PIN_LED_EXT, LOW);
}

/**
 * Evaluasi alarm fail-safe lokal: langsung aktif jika ada bahaya, meski internet putus.
 */
inline void evaluateLocalAlarm(SensorData& data) {
  bool dangerGempa = (data.sensor_mpu_ok && data.gempa_g_force >= THRESHOLD_GEMPA_G_FORCE);
  bool dangerApi   = (data.sensor_flame_ok && data.api_detected);
  bool dangerGas   = (data.sensor_mq2_ok && data.gas_detected);
  bool dangerFlood = (data.sensor_flood_ok && data.water_level_cm >= THRESHOLD_BANJIR_CM);

  data.flood_detected = dangerFlood;

  if (dangerGempa || dangerApi || dangerGas || dangerFlood) {
    data.is_emergency = true;
    digitalWrite(PIN_BUZZER, HIGH);
    digitalWrite(PIN_LED_EXT, HIGH);
  } else {
    data.is_emergency = false;
    digitalWrite(PIN_BUZZER, LOW);
    digitalWrite(PIN_LED_EXT, LOW);
  }
}

#endif
