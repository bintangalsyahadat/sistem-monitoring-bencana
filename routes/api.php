<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeviceDataController;

/*
|--------------------------------------------------------------------------
| API Routes - SIMBANA (Sistem Informasi Monitoring Bencana Terpadu)
|--------------------------------------------------------------------------
| Seluruh endpoint REST API untuk komunikasi mikrokontroler ESP8266
| serta endpoint polling real-time untuk browser dashboard.
*/

Route::middleware('api')->prefix('v1')->group(function () {

    // 1. Ingestion Data Telemetri dari Node ESP8266 (HTTP POST JSON)
    Route::post('/devices/{uuid}/data', [DeviceDataController::class, 'receiveData']);

    // 2. Real-time Telemetry Polling Endpoint untuk Dashboard Web (Setiap 1 Detik)
    Route::get('/devices/{uuid}/telemetry', [DeviceDataController::class, 'getTelemetryLive']);

    // 2b. Real-time Telemetry Polling Seluruh Stasiun / 5 Kampus Sekaligus (Dashboard Multi-Node)
    Route::get('/telemetry/live-all', [DeviceDataController::class, 'getAllTelemetryLive']);

    // 3. Status Layanan Server SIMBANA
    Route::get('/status', function () {
        return response()->json([
            'status'    => 'online',
            'system'    => 'SIMBANA Multi-Hazard Early Warning System',
            'version'   => '2.0.0',
            'timestamp' => now()->toIso8601String(),
            'sensors'   => [
                'gempa'  => 'MPU-6050 Accelerometer (g-force)',
                'api'    => 'Flame Sensor Digital (DO)',
                'gas'    => 'MQ-2 / MQ-135 Gas Sensor (PPM)',
                'banjir' => 'Water Raindrop / Moisture Sensor (DO)'
            ]
        ]);
    });
});
