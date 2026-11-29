<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Threshold;

class ThresholdsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing thresholds
        Threshold::truncate();

        // Create default MPU-6050 G-Force thresholds
        $thresholds = [
            [
                'min_value' => 0.25,
                'description' => 'warning',
                'color' => '#ffc107',
                'notification_enabled' => true,
                'notification_message' => 'Waspada: Getaran gempa {magnitude} G terdeteksi di {location}. Harap bersiaga.',
                'auto_alert' => false,
                'priority' => 1
            ],
            [
                'min_value' => 0.50,
                'description' => 'danger',
                'color' => '#e74a3b',
                'notification_enabled' => true,
                'notification_message' => 'BAHAYA: Getaran gempa kuat {magnitude} G terdeteksi di {location}! Segera lakukan pengamanan.',
                'auto_alert' => true,
                'priority' => 2
            ],
            [
                'min_value' => 0.70,
                'description' => 'critical',
                'color' => '#dc3545',
                'notification_enabled' => true,
                'notification_message' => 'KRITIS: Getaran gempa ekstrem {magnitude} G terdeteksi di {location}! SEGERA EVAKUASI.',
                'auto_alert' => true,
                'priority' => 3
            ]
        ];

        foreach ($thresholds as $threshold) {
            Threshold::create($threshold);
        }

        $this->command->info('Default thresholds seeded successfully!');
    }
}
