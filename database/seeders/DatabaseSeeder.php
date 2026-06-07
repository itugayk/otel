<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Yönetici kullanıcı (Filament /admin girişi)
        User::updateOrCreate(
            ['email' => 'admin@vivrehotel.com'],
            [
                'name'     => 'Vivre Admin',
                'password' => bcrypt('password'),
            ],
        );

        $this->call([
            SettingSeeder::class,
            RoomTypeSeeder::class,
            AmenitySeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
