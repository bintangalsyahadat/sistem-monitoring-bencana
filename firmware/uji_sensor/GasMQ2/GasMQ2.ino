// GasMQ2 - monitoring gas MQ-2 pada ESP8266 (NodeMCU / Wemos D1 mini)
// Data (DO) sensor MQ-2 -> D7 (GPIO13) pada ESP8266
// VCC sensor -> sesuai modul (biasanya 5V, cek modul Anda)
// GND sensor -> GND ESP8266
// Tanpa buzzer.

const int MQ2_PIN = D7;

void setup() {
  Serial.begin(115200);
  pinMode(MQ2_PIN, INPUT);
  Serial.println("================================");
  Serial.println("      MONITORING GAS MQ-2");
  Serial.println("      ESP8266 - pin D7");
  Serial.println("================================");
}

void loop() {
  int gasStatus = digitalRead(MQ2_PIN);
  Serial.println("--------------------------------");
  Serial.print("Nilai digital D7: ");
  Serial.println(gasStatus);
  if (gasStatus == LOW) {
    Serial.println("STATUS: GAS TERDETEKSI!");
  } else {
    Serial.println("STATUS: NORMAL");
  }
  delay(1000);
}
