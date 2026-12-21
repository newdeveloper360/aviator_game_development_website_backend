<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::query()->firstOrCreate([], [
            'company_name' => 'Aviator Game Development',
            'site_title' => 'Aviator Game Development | Custom & White Label Games',
            'meta_description' => 'Custom and white label Aviator games with real-time rounds, platform APIs, and admin tools for player accounts, activity, and bet history.',
            'meta_keywords' => 'Aviator game development, white label Aviator game, Aviator API integration, Aviator admin panel',
            'email' => 'aviatorgamedevelopment@gmail.com',
            'website' => 'https://aviatorgamedevelopment.com',
            'address' => 'India',
            'maintenance_mode' => false,
            'maintenance_message' => 'We are under maintenance.',
        ]);
    }
}
