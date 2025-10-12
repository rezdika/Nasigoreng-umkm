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
            ['key' => 'contact_phone_primary', 'value' => '089520201383', 'group' => 'contact'],
            ['key' => 'contact_phone_secondary', 'value' => '089520201383', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '6289520201383', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'rezdika31@gmail.com', 'group' => 'contact'],
            ['key' => 'contact_hours', 'value' => '06:00 - 22:00 WIB', 'group' => 'contact'],
            
            // Social Media
            ['key' => 'social_facebook', 'value' => 'https://web.facebook.com/groups/674560366297929/', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://www.instagram.com/rezdkaakbr_', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://www.youtube.com/@selaluprustasi3125', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://x.com/choco_cream18?t=W6Uc5IUGl84llTI1EzKPag&s=09', 'group' => 'social'],
            
            // Maps
            ['key' => 'maps_url', 'value' => 'https://maps.app.goo.gl/jNqCQQS5cCTXEioA7', 'group' => 'contact'],
            ['key' => 'maps_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5654852383404!2d107.7277170719489!3d-6.942417993057633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c3fe481ab53b%3A0x7987ea011d96f56!2sNasi%20goreng%20Alif!5e0!3m2!1sid!2sid!4v1760066344553!5m2!1sid!2sid', 'group' => 'contact']
        ];
        
        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
