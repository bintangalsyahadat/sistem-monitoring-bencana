
#include <Wire.h>

#define SDA_PIN D2
#define SCL_PIN D1
#define LED_PIN D5

// Batas deteksi getaran
#define THRESHOLD 0.25

float previousX = 0;
float previousY = 0;
float previousZ = 0;

void setup() {
  Serial.begin(9600);

  pinMode(LED_PIN, OUTPUT);
  digitalWrite(LED_PIN, LOW);

  Wire.begin(SDA_PIN, SCL_PIN);

  // Inisialisasi MPU6050
  Wire.beginTransmission(0x68);
  Wire.write(0x6B);
  Wire.write(0);
  byte error = Wire.endTransmission();

  if (error == 0) {
    Serial.println("MPU6050 berhasil terhubung!");
  } else {
    Serial.println("MPU6050 tidak ditemukan!");
  }

  Serial.println("Sistem deteksi getaran aktif");
}

void loop() {
  // Membaca data accelerometer
  Wire.beginTransmission(0x68);
  Wire.write(0x3B);
  Wire.endTransmission(false);

  Wire.requestFrom(0x68, 6, true);

  if (Wire.available() >= 6) {

    int16_t AcX = Wire.read() << 8 | Wire.read();
    int16_t AcY = Wire.read() << 8 | Wire.read();
    int16_t AcZ = Wire.read() << 8 | Wire.read();

    // Konversi ke satuan G
    float x = AcX / 16384.0;
    float y = AcY / 16384.0;
    float z = AcZ / 16384.0;

    // Menghitung perubahan gerakan
    float changeX = abs(x - previousX);
    float changeY = abs(y - previousY);
    float changeZ = abs(z - previousZ);

    float vibration = changeX + changeY + changeZ;

    Serial.print("Getaran: ");
    Serial.println(vibration);

    // Deteksi getaran
    if (vibration > THRESHOLD) {
      digitalWrite(LED_PIN, HIGH);
      Serial.println("GETARAN TERDETEKSI - LED ON");
    } else {
      digitalWrite(LED_PIN, LOW);
      Serial.println("Kondisi stabil - LED OFF");
    }

    previousX = x;
    previousY = y;
    previousZ = z;
  }

  delay(50);
}
