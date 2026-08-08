<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::query()->firstOrCreate(['id' => 1], [
            'site_name' => 'Certificate Marketplace',
            'contact_email' => 'support@certificatemarketplace.test',
            'contact_phone' => '+1 (800) 555-0199',
            'address' => '123 Learning Street, Knowledge City, USA',
            'facebook_url' => 'https://facebook.com',
            'twitter_url' => 'https://twitter.com',
            'linkedin_url' => 'https://linkedin.com',
            'instagram_url' => 'https://instagram.com',
        ]);
    }
}
