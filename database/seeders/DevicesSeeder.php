<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\TelemetryLive;
use App\Models\User;

class DevicesSeeder extends Seeder
{
    public function run(): void
    {
        // Cari user admin sebagai owner default seeder
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $adminId = $admin ? $admin->id : 1;

        $devices = [
            [
                'uuid' => 'SIMBANA-NODE-001',
                'device_name' => 'SIMBANA Node Kampus 1 (Rektorat)',
                'location_name' => 'Gedung Rektorat Kampus 1',
                'location_detail' => 'Lantai 2, Ruang Server',
                'latitude' => -7.8105,
                'longitude' => 112.0165,
                'status' => 'aktif',
                'last_seen' => null, // Belum pernah kirim telemetri (OFFLINE)
                'live' => [
                    'gempa_g_force' => 0.00,
                    'gempa_status' => 'SAFE',
                    'api_detected' => false,
                    'gas_ppm' => 0,
                    'gas_status' => 'SAFE',
                    'flood_detected' => false,
                    'water_level_cm' => 0.0,
                    'global_status' => 'NORMAL',
                    'wifi_rssi' => null,
                ]
            ],
            [
                'uuid' => 'SIMBANA-NODE-002',
                'device_name' => 'SIMBANA Node Kampus 2 (Teknik)',
                'location_name' => 'Gedung Fakultas Teknik Kampus 2',
                'location_detail' => 'Lantai Dasar, Lab IoT & Robotika',
                'latitude' => -7.8150,
                'longitude' => 112.0200,
                'status' => 'aktif',
                'last_seen' => null, // Belum pernah kirim telemetri (OFFLINE)
                'live' => [
                    'gempa_g_force' => 0.00,
                    'gempa_status' => 'SAFE',
                    'api_detected' => false,
                    'gas_ppm' => 0,
                    'gas_status' => 'SAFE',
                    'flood_detected' => false,
                    'water_level_cm' => 0.0,
                    'global_status' => 'NORMAL',
                    'wifi_rssi' => null,
                ]
            ],
            [
                'uuid' => 'SIMBANA-NODE-003',
                'device_name' => 'SIMBANA Node Kampus 3 (Perpustakaan)',
                'location_name' => 'Gedung Perpustakaan Pusat',
                'location_detail' => 'Lantai 1, Ruang Baca',
                'latitude' => -7.8080,
                'longitude' => 112.0120,
                'status' => 'aktif',
                'last_seen' => null, // Belum pernah kirim telemetri (OFFLINE)
                'live' => [
                    'gempa_g_force' => 0.00,
                    'gempa_status' => 'SAFE',
                    'api_detected' => false,
                    'gas_ppm' => 0,
                    'gas_status' => 'SAFE',
                    'flood_detected' => false,
                    'water_level_cm' => 0.0,
                    'global_status' => 'NORMAL',
                    'wifi_rssi' => null,
                ]
            ],
            [
                'uuid' => 'SIMBANA-NODE-004',
                'device_name' => 'SIMBANA Node Kampus 4 (Asrama)',
                'location_name' => 'Gedung Asrama Mahasiswa',
                'location_detail' => 'Lobby Utama',
                'latitude' => -7.8200,
                'longitude' => 112.0250,
                'status' => 'nonaktif',
                'last_seen' => null, // Belum pernah kirim telemetri (OFFLINE)
                'live' => [
                    'gempa_g_force' => 0.00,
                    'gempa_status' => 'SAFE',
                    'api_detected' => false,
                    'gas_ppm' => 0,
                    'gas_status' => 'SAFE',
                    'flood_detected' => false,
                    'water_level_cm' => 0.0,
                    'global_status' => 'NORMAL',
                    'wifi_rssi' => null,
                ]
            ],
        ];

        foreach ($devices as $data) {
            $liveData = $data['live'];
            unset($data['live']);

            $data['owner_id'] = $adminId;

            // Gunakan updateOrCreate untuk menghindari duplikasi jika dijalankan ulang
            $device = Device::updateOrCreate(
                ['uuid' => $data['uuid']],
                $data
            );

            TelemetryLive::updateOrCreate(
                ['device_id' => $device->id],
                array_merge(['updated_at' => now()], $liveData)
            );
        }

        $this->command->info('SIMBANA Devices and Telemetry Live seeded successfully!');
    }
}
