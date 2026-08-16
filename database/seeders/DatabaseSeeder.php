<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // حساب مدير لوحة التحكم (إدارة الاتصال المؤسسي والإعلام)
        User::updateOrCreate(
            ['email' => 'admin@tahfeez.sa'],
            [
                'name' => 'إدارة الاتصال المؤسسي والإعلام',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            SettingsSeeder::class,
            HomeContentSeeder::class,
            MediaSeeder::class,
            MembersSeeder::class,
            EducationSeeder::class,
            ServicesSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
