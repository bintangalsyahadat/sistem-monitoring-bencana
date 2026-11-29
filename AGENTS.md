# 📋 Product Requirement Document (PRD) & AI Developer Guidelines
**Project Name:** SIMBANA (Sistem Informasi Monitoring Bencana Terpadu)  
**Target Architecture:** Full-stack Web Application (Laravel 12 + Blade + Tailwind CSS + MySQL)  
**Design Standard:** Organic Modern / Soft-Minimalist Fintech Command Center  
**Typography:** Google Fonts (`Plus Jakarta Sans` & `JetBrains Mono`)  
**Data Sources:** ESP8266 IoT Telemetry (Multi-Hazard: Gempa MPU-6050, Api Flame DO, Gas MQ-2 DO, Banjir Water Level A0) + REST API Polling

---

## 🎯 1. Ringkasan Eksekutif & Karakteristik Platform
SIMBANA adalah platform **SaaS Multi-Tenant** Early Warning System (EWS) dan monitoring kebencanaan multirisk real-time berbasis Internet of Things (IoT) untuk lingkungan kampus, gedung terpadu, maupun instansi mandiri. Setiap pengguna terdaftar dapat mendaftarkan, memantau, dan membagikan akses node EWS miliknya secara dinamis. Sistem memonitor 4 potensi bahaya utama secara terpisah:
1. **Gempa Bumi** (Akselerometer MPU-6050 via I2C Bus)
2. **Kebakaran / Nyala Api** (Flame Sensor Digital DO)
3. **Kebocoran Gas** (MQ-2 Gas Sensor Digital DO)
4. **Banjir / Genangan Air** (Water Level Sensor Analog A0)

Aplikasi memiliki dua mode operasional tampilan (keduanya membutuhkan autentikasi login):
- **/dashboard**: Berjalan 100% menggunakan data real dari database yang terisolasi per akun (`Device::accessibleBy(auth()->id())`) dan sensor IoT nyata via live polling AJAX (`GET /telemetry/live-all` tiap 2.5 detik). Jika tidak ada data telemetry masuk dalam 30 detik terakhir, sistem secara jujur menampilkan status **OFFLINE** / Node Terputus.
- **/demo**: Lingkungan presentasi / simulasi interaktif mandiri (5 node kampus simulasi) yang terisolasi dari database produksi, dilengkapi **Panel Skenario Bahaya** (Aman, Gempa 0.92G, Api Terdeteksi, Gas Bocor, Banjir 3.4cm, Bahaya Ganda, dan Semua Offline) untuk demonstrasi visual tanpa membutuhkan alat fisik aktif.

---

## 🎨 2. Design System & Standar Visual (Wajib Konsisten untuk Semua Developer)

Semua halaman (termasuk **Landing Page**, **Dashboard**, **Demo**, dan modul CRUD) **wajib tunduk** pada design system berikut agar tampilan menyatu dan harmonis.

### A. Palet Warna (Color Palette)
| Elemen / Token | Hex Code | Utility Tailwind CSS | Deskripsi |
| :--- | :--- | :--- | :--- |
| **Canvas Background** | `#f5f7fb` | `bg-[#f5f7fb]` | Background utama aplikasi (soft cool slate/gray-blue, **bukan putih murni `#ffffff`**) |
| **Primary Brand (Sage Green)** | `#3d7c6c` | `bg-[#3d7c6c]`, `text-[#3d7c6c]` | Aksen utama navigasi, sidebar, tombol primer, dan identitas brand |
| **Primary Hover / Light** | `#4e9381`, `#dceee9`, `#f0f7f5` | `bg-[#4e9381]`, `bg-[#dceee9]`, `bg-[#f0f7f5]` | State hover, badge background soft, dan active menu glow |
| **Accent Glow / Highlight** | `#fed049` / `#f8d264` | `bg-[#fed049]`, `text-[#fed049]` | Aksen logo badge, bintang rating, status warning, dan highlight chips |
| **Card Surface** | `#ffffff` | `bg-white` | Kartu konten dengan border halus |
| **Card Border** | `rgba(226, 232, 240, 0.8)` | `border border-slate-200/80` atau `border-slate-100` | Border tipis elegan tanpa bayangan gelap kotor |
| **Danger / Fire / Alarm** | `#e11d48` / `#f43f5e` | `rose-600`, `rose-500`, `rose-50` | Status bahaya, peringatan gempa/api/gas/banjir |
| **Water / Flood Blue** | `#0ea5e9` | `sky-500`, `sky-50` | Indikator visual ketinggian air dan tabung level air |
| **Gas / Caution Amber** | `#f59e0b` | `amber-500`, `amber-50` | Indikator visual gas |
| **Offline / Inactive Gray** | `#64748b` | `slate-500`, `slate-100` | Status offline, sensor terputus, atau data kosong |

### B. Tipografi (Typography)
- **Primary / Body Font:** `'Plus Jakarta Sans', -apple-system, sans-serif`
  - Digunakan untuk heading, navbar, deskripsi, paragraf, tombol, dan teks landing page.
  - Heading menggunakan ketebalan `font-bold` atau `font-extrabold` dengan tracking rapat (`tracking-tight`).
- **Telemetry / Mono Font:** `'JetBrains Mono', monospace`
  - Digunakan khusus untuk pembacaan angka sensor, telemetry live (`0.02 G`, `2.5 cm`), koordinat GPS, timestamp jam realtime, dan badge status (`ONLINE`, `OFFLINE`, `AMAN`, `BAHAYA`).

### C. Geometri & Sudut (Corner Radii)
- **Container / Card Besar:** `rounded-3xl` (`1.75rem` / `28px`). Memberikan nuansa organic modern yang ramah dan premium.
- **Card Sedang / Sub-komponen / Input / Button:** `rounded-2xl` (`1.25rem` / `20px`).
- **Pills / Badges / Tags:** `rounded-full` (`9999px`).

### D. Shadow, Layering & Konfigurasi Tailwind Standar
- Gunakan soft shadow halus (`.soft-card-shadow`, konsisten dengan `layouts/app.blade.php` & `layouts/guest.blade.php`):
  ```css
  .soft-card-shadow {
      box-shadow: 0 4px 25px -4px rgba(112, 144, 176, 0.12), 0 2px 8px -2px rgba(112, 144, 176, 0.06);
  }
  ```
- Hindari penggunaan `shadow-2xl` hitam pekat atau class Bootstrap legacy (`card-header`, `col-md-`, `btn-primary`, dll).
- Gunakan **Tailwind CSS CDN** + **Font Awesome 6.5.1** dengan `tailwind.config` standar berikut agar token seperti `bg-sage-600`, `text-sage-700`, `bg-appbg`, dan `font-mono` seragam di semua halaman:
  ```html
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
      tailwind.config = {
          theme: {
              extend: {
                  colors: {
                      appbg: '#f5f7fb',
                      sage: {
                          50: '#f0f7f5',
                          100: '#dceee9',
                          200: '#bcddd4',
                          500: '#4e9381',
                          600: '#3d7c6c',
                          700: '#326659',
                          800: '#2a5349',
                      },
                      amberchip: '#f8d264',
                  },
                  fontFamily: {
                      sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                      mono: ['"JetBrains Mono"', 'monospace'],
                  },
                  borderRadius: {
                      '2xl': '1.25rem',
                      '3xl': '1.75rem',
                      '4xl': '2.25rem',
                  }
              }
          }
      }
  </script>
  ```

### E. Format Waktu & Jam (Strict Rule)
- **Wajib menggunakan format 24 jam dengan pemisah titik dua (colon `:`):** `HH:mm:ss` (Contoh: `14:35:10 WIB`, `Live Synced (14:35:10)`).
- **Dilarang** menggunakan pemisah titik untuk jam (`14.35.10`) agar konsisten dengan standar ISO/telemetry internasional.

---

## 🚀 3. Panduan Khusus Developer Landing Page (`resources/views/landing/*`)

> **⚠️ Catatan Penting Lokasi File:**
> Route `/` ditangani oleh `LandingController@index` yang merender **`resources/views/landing/index.blade.php`** dengan layout **`resources/views/layouts/landing.blade.php`** (bukan `welcome.blade.php`). Halaman publik lainnya adalah `landing/features.blade.php`, `landing/about.blade.php`, dan `landing/contact.blade.php`.
> Saat ini `layouts/landing.blade.php` dan `landing/*.blade.php` masih berisi template **Bootstrap legacy** ("Earthquake Monitoring System" / SW-420), sehingga **harus dirombak total** menggunakan Tailwind CSS CDN dan Design System SIMBANA (lihat `layouts/guest.blade.php` sebagai referensi gaya).

Bagi developer yang mengerjakan halaman **Landing Page / Public Portal**:
1. **Kesan Pertama (Hero Section):**
   - Gunakan latar canvas `#f5f7fb` dengan aksen dekoratif organic blob halus berwarna sage green (`#3d7c6c`/`#f0f7f5`) dan aksen gold soft (`#fed049`).
   - Sediakan tombol Call-to-Action (CTA):
     - **"Buka Live Dashboard"** (Menuju `route('dashboard')` / `/dashboard` - Primary button `bg-[#3d7c6c] hover:bg-[#326659] text-white rounded-2xl`).
     - **"Coba Simulasi EWS"** (Menuju `route('demo')` / `/demo` - Secondary button `bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 rounded-2xl`).
     - *Catatan Auth:* `/dashboard` dan `/demo` dilindungi middleware `auth` (pengunjung yang belum login akan diarahkan ke `/login`). Sertakan juga alur **Daftar Akun (`/register`)** atau **Masuk (`/login`)** untuk onboarding pengguna baru SaaS.
2. **Fitur Showcase (4 Pilar Sensor & SaaS Multi-Node):**
   - Tampilkan 4 pilar sensor terpisah:
     1. *Deteksi Dini Gempa (Akselerasi 3-Axis MPU-6050 & G-Force)*
     2. *Deteksi Nyala Api Dini (Optik Inframerah Flame Sensor DO)*
     3. *Monitoring Kebocoran Gas & Asap (MQ-2 Digital Threshold)*
     4. *Pemantauan Ketinggian Air & Banjir (Water Level Analog A0, 0.0–4.0 cm)*
   - Tonjolkan kemampuan **Multi-Node Dinamis (SaaS Multi-Tenant)**: pengguna dapat mendaftarkan banyak node EWS mandiri (`Tambahkan Node`), memantau peta GIS real-time, serta membagikan akses node ke anggota tim.
3. **Komponen Header & Footer:**
   - Navigasi atas rounded floating bar atau sticky glassmorphism.
   - Logo SIMBANA dengan icon badge berlatar gold `#fed049` (`fa-shapes`) dan tipografi Plus Jakarta Sans bold.
   - Tautan navigasi yang sesuai dengan route tersedia:
     - Publik: **Beranda** (`route('landing')`), **Fitur Sistem** (`route('features')`), **Tentang** (`route('about')`), **Kontak** (`route('contact')`).
     - Akses Aplikasi: **Masuk** (`route('login')`), **Daftar** (`route('register')`), serta **Dashboard** (`route('dashboard')`) / **Mode Demo** (`route('demo')`) saat user sudah login (`@auth`).
4. **Desain Responsif:**
   - Desain wajib mobile-first dan rapi di viewport smartphone (360px - 414px) hingga desktop widescreen (1440px+).

---

## 🔌 4. Arsitektur Perangkat Keras & Realitas Pin IoT
Dalam dokumentasi, telemetry API, dan visualisasi UI, perhatikan arsitektur mikrokontroler ESP8266:
1. **ESP8266 hanya memiliki 1 pin ADC (Analog to Digital Converter) yaitu `A0`:**
   - Pin `A0` ini didedikasikan sepenuhnya untuk **Sensor Ketinggian Air (Water Level)** membaca ketinggian air analog 0.0 s/d 4.0 cm.
2. **Sensor Gas MQ-2 dihubungkan ke Digital Pin (DO):**
   - Threshold batas gas dikalibrasi via trimpot komparator modul MQ-2. Nilai statusnya adalah digital (`NORMAL` vs `BOCOR` / `PEKAT`), bukan nilai ppm analog mentah.
3. **Sensor Api (Flame Sensor) dihubungkan ke Digital Pin (DO):**
   - Status digital (`AMAN` vs `TERBAKAR` / `API`).
4. **Sensor Gempa (MPU-6050):**
   - Dihubungkan ke bus I2C (`D1` SCL, `D2` SDA) membaca percepatan getaran dalam satuan gravitasi bumi ($G$).
5. **PENGELOLAAN FIRMWARE:**
   - Folder `firmware/` berisi sketch mikrokontroler modular (`esp8266_simbana_node/`) dan diizinkan untuk di-maintain serta di-commit seiring pembaruan arsitektur sensor hardware.

---

## 🗂️ 5. Struktur Route Aplikasi
- **Public Landing Routes (`LandingController`):**
  - `GET /` (`route('landing')`) : Landing Page utama (`landing/index.blade.php`)
  - `GET /features` (`route('features')`) : Halaman detail fitur sensor (`landing/features.blade.php`)
  - `GET /about` (`route('about')`) : Halaman tentang sistem (`landing/about.blade.php`)
  - `GET /contact` (`route('contact')`) : Halaman kontak (`landing/contact.blade.php`)
- **Auth Routes (Laravel Breeze):**
  - `GET /login`, `GET /register` : Halaman masuk & registrasi akun SaaS
- **Authenticated App Routes (`auth`):**
  - `GET /dashboard` (`route('dashboard')`, `auth` + `verified`) : Dashboard Operasional Real-time (Data riil MySQL per-user + ESP8266 Live)
  - `GET /demo` (`route('demo')`, `auth`) : Environment Demo/Simulasi EWS Interaktif (Panel kendali skenario bahaya)
  - `GET /telemetry/live-all` (`route('telemetry.live-all')`, `auth`) : Endpoint polling telemetry aktif khusus node milik/diakses user
  - `GET /devices` (`route('devices.index')`, `auth`) : Manajemen Perangkat Node EWS & Share Akses
- **Admin Routes (`auth` + `AdminMiddleware`):**
  - `GET /device-logs` (`route('device-logs.index')`) : Riwayat Log Telemetry & Kejadian Bencana
  - `GET /thresholds` (`route('thresholds.index')`) : Pengaturan Ambang Batas Peringatan Dini
  - `GET /settings`, `GET /analytics`, `GET /activity-logs`, `GET /users`
- **IoT Hardware API Routes (`routes/api.php`):**
  - `POST /api/v1/devices/{uuid}/data` : Ingestion telemetry JSON dari ESP8266
  - `GET /api/v1/telemetry/live-all` : REST Endpoint telemetry publik/eksternal

---

## 🌿 6. Aturan Git Workflow & Standar Kolaborasi Tim (Wajib Dipatuhi)

Untuk menjaga stabilitas branch utama (`main`) dan mencegah conflict antar developer:

### A. Selalu Buat Branch Baru dari `main`
Sebelum mulai mengerjakan fitur baru atau perbaikan, **wajib** selalu menarik update terbaru dari `main`:
```bash
# 1. Pindah ke branch main dan pastikan sinkron dengan remote
git checkout main
git pull origin main

# 2. Buat branch fitur baru
git checkout -b feat/nama-fitur
# Contoh:
# git checkout -b feat/landing-page
# git checkout -b fix/styling-navbar
```

### B. Konvensi Penamaan Branch
- `feat/nama-fitur` : Untuk pengembangan fitur baru atau halaman baru (misal: `feat/landing-hero`, `feat/landing-page`).
- `fix/nama-bug` : Untuk perbaikan bug atau tampilan yang error (misal: `fix/water-card-layout`).
- `chore/nama-tugas` : Untuk pembaruan konfigurasi, dokumentasi, atau dependencies.

### C. Alur Kerja Commit & Push
1. Kerjakan fitur hanya pada branch yang telah dibuat.
2. Lakukan commit secara berkala dengan pesan yang deskriptif:
   ```bash
   git add .
   git commit -m "feat: implementasi hero section landing page"
   ```
3. Push branch ke repository GitHub:
   ```bash
   git push -u origin feat/nama-fitur
   ```

### D. Standar Pengajuan Pull Request (PR)
1. **Dilarang langsung commit atau push ke branch `main`!**
2. Buka repository di GitHub, lalu buat **Pull Request (PR)** dari branch fitur Anda ke branch `main`.
3. Cantumkan ringkasan perubahan yang dilakukan pada deskripsi PR.
4. Lakukan review kode mandiri dan pastikan tidak ada konflik dengan `main`.
5. Setelah PR di-review atau disetujui, branch dapat di-merge ke `main`, lalu branch fitur lokal dapat dihapus:
   ```bash
   git checkout main
   git pull origin main
   git branch -d feat/nama-fitur
   ```


