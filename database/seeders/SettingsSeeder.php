<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Contact Information
            ['key' => 'contact_address', 'value' => 'Pasar Tradisional Blok A No. 15', 'group' => 'contact'],
            ['key' => 'contact_city', 'value' => 'Jl. Pasar Raya, Jakarta Pusat', 'group' => 'contact'],
            ['key' => 'contact_postal', 'value' => 'DKI Jakarta 10110', 'group' => 'contact'],
            ['key' => 'contact_phone_primary', 'value' => '0812-3456-7890', 'group' => 'contact'],
            ['key' => 'contact_phone_secondary', 'value' => '021-1234-5678', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'info@nasigorengalif.com', 'group' => 'contact'],
            ['key' => 'contact_hours', 'value' => '06:00 - 22:00 WIB', 'group' => 'contact'],
            
            // Social Media
            ['key' => 'social_facebook', 'value' => '#', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => '#', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => '#', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => '#', 'group' => 'social'],
            
            // Maps
            ['key' => 'maps_url', 'value' => 'https://maps.google.com', 'group' => 'contact'],
            ['key' => 'maps_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613!3d-6.1944491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sMonas%2C%20Gambir%2C%20Kecamatan%20Gambir%2C%20Kota%20Jakarta%20Pusat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sen!2sid!4v1635724073795!5m2!1sen!2sid', 'group' => 'contact']
        ];
        
        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
