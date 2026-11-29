<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Traits\LogsActivity;

class AdminSeeder extends Seeder
{
    use LogsActivity;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@simbana.id'],
            [
                'name' => 'Administrator SIMBANA',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '+62123456789',
                'address' => 'Jl. Sudirman No. 123',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'timezone' => 'Asia/Jakarta',
                'email_notifications' => true,
                'sms_notifications' => false,
                'push_notifications' => true,
                'language' => 'id',
                'bio' => 'Pengelola Platform SIMBANA',
                'email_verified_at' => now()
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@simbana.id'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '+628987654321',
                'address' => 'Jl. Thamrin No. 456',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'timezone' => 'Asia/Jakarta',
                'email_notifications' => true,
                'sms_notifications' => false,
                'push_notifications' => true,
                'language' => 'id',
                'bio' => 'Akun pengguna standar SIMBANA',
                'email_verified_at' => now()
            ]
        );

        $this->command->info('Admin and Test user seeded successfully!');
    }
}
