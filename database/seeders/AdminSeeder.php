<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@tracknova.com'],
            [
                'password' => Hash::make('admin12345'),
            ]
        );

        // 2. Buat Profil untuk Admin
        $admin->profile()->firstOrCreate([
            'full_name' => 'System Administrator',
            'job_title' => 'Super Admin',
        ]);

        $admin->assignRole('admin');

        $this->command->info('Akun Admin berhasil dibuat! (Email: admin@tracknova.com | Pass: admin12345)');
    }
}
