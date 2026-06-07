<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::putMany([
            'name'                 => config('hotel.name'),
            'short_name'           => config('hotel.short_name'),
            'tagline'              => config('hotel.tagline'),
            'description'          => config('hotel.description'),
            'contact_phone'        => config('hotel.contact_phone'),
            'contact_phone_e164'   => config('hotel.contact_phone_e164'),
            'whatsapp'             => config('hotel.whatsapp'),
            'contact_email'        => config('hotel.contact_email'),
            'address'              => config('hotel.address'),
            'map_embed'            => config('hotel.map_embed'),
            'social'               => config('hotel.social'),
            'currency'             => config('hotel.currency'),
            'currency_symbol'      => config('hotel.currency_symbol'),
            'check_in_time'        => config('hotel.check_in_time'),
            'check_out_time'       => config('hotel.check_out_time'),
            'min_nights'           => config('hotel.min_nights'),
            'max_guests'           => config('hotel.max_guests'),
            'booking_horizon_days' => config('hotel.booking_horizon_days'),
            'working_hours'        => config('hotel.working_hours'),
            'holidays'             => config('hotel.holidays'),
            'stats'                => config('hotel.stats'),
        ]);
    }
}
