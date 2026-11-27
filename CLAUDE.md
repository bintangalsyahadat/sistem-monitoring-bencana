# CLAUDE.md - AI & Developer Quick Reference Guide

## 📌 Project Overview
- **Project Name:** SIMBANA (Sistem Informasi Monitoring Bencana Terpadu)
- **Framework:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, Chart.js, Leaflet.js
- **Database:** MySQL
- **IoT Target:** ESP8266 Multi-Hazard EWS Node (Earthquake, Fire, Gas, Flood)

---

## 🛠️ Common Commands

### Local Development
```bash
# Start Laravel development server
php artisan serve

# Run Vite dev server (if building assets)
npm run dev

# Clear and rebuild application caches
php artisan optimize:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear

# Database migrations & seeders
php artisan migrate
php artisan db:seed
```

---

## 🎨 Design System Cheat Sheet (Must Follow)
All developers (including Landing Page and Dashboard authors) must adhere to these tokens:

- **Background:** `#f5f7fb` (Soft cool slate-gray canvas, never pure white `#ffffff`)
- **Primary Brand (Sage Green):** `#3d7c6c` (Hover: `#326659`, Soft tint: `#f0f7f5` / `#dceee9`)
- **Accent Highlight (Gold):** `#fed049` / `#f8d264` (Badge icon glow, warning accents)
- **Status Colors:**
  - Danger / Fire / Emergency: `rose-600` (`#e11d48`)
  - Flood / Water: `sky-500` (`#0ea5e9`)
  - Gas: `amber-500` (`#f59e0b`)
  - Offline: `slate-400` / `slate-500` (`#64748b`)
- **Typography:**
  - UI/Text: `'Plus Jakarta Sans', sans-serif`
  - Telemetry/Numbers/Badges: `'JetBrains Mono', monospace`
- **Border Radius:**
  - Main containers & cards: `rounded-3xl` (`28px` / `1.75rem`)
  - Buttons, inner boxes & inputs: `rounded-2xl` (`20px` / `1.25rem`)
  - Badges & status pills: `rounded-full`
- **Time Convention:** Always 24-hour with colons (`HH:mm:ss`), e.g. `14:35:10 WIB`.

---

## 🚨 Critical Hardware & Firmware Rules
1. **FIRMWARE DIRECTORY LOCK:**
   - **NEVER** edit, touch, or commit anything inside `firmware/` without explicit permission from the lead developer.
2. **ESP8266 ADC Limitation:**
   - ESP8266 only has **1 ADC Pin (`A0`)** used exclusively for **Water Level Sensor (Analog)**.
   - **MQ-2 Gas Sensor** uses **Digital DO** (Threshold comparator: NORMAL vs BOCOR).
   - **Flame Sensor** uses **Digital DO** (AMAN vs API).
   - **MPU-6050** uses **I2C Bus** (`D1` SCL, `D2` SDA).
3. **Dashboard vs Demo Separation:**
   - `/dashboard`: 100% real database & live AJAX polling (`/api/v1/telemetry/live-all`). Shows true `OFFLINE` state when no telemetry arrives within 30s.
   - `/demo`: Self-contained interactive scenario simulation for presentations and visual tests.

---

## 📐 Code Style & Architecture
- Keep business logic in Controllers and Service classes.
- Use Tailwind CSS utility classes; avoid inline style attributes unless dynamic (e.g. dynamic width/height percentages).
- For maps, use Leaflet with Esri World StreetMap (free, no API key required).
- Always verify changes via local browser testing or running unit/feature tests before committing.

---

## 🌿 Git & Pull Request Workflow (Strictly Followed)

### 1. Branching Rule: Always Branch from `main`
Never start coding directly on `main` or an outdated branch. Always pull the latest `main` first:
```bash
git checkout main
git pull origin main
git checkout -b feat/<feature-name>   # or fix/<issue-name>
```

### 2. Branch Naming Conventions
- `feat/<name>` : New features or page implementations (e.g. `feat/landing-page`).
- `fix/<name>` : Bug fixes or layout corrections (e.g. `fix/mobile-nav`).
- `chore/<name>` : Docs, configs, or maintenance tasks.

### 3. Pull Request Protocol
- **Direct push to `main` is strictly prohibited.**
- Push your feature branch to the remote repository:
  ```bash
  git push -u origin feat/<feature-name>
  ```
- Open a **Pull Request (PR)** targeting the `main` branch on GitHub.
- Add a clear description of changes made and screenshots if UI changes are involved.
- Resolve any merge conflicts before merging into `main`.


