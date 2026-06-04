<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            [
                'key' => 'bitdefender_price',
                'label' => 'Bitdefender Prijs',
                'value' => '1.50',
                'type' => 'decimal',
            ],
            [
                'key' => 'datto_price',
                'label' => 'Datto Prijs',
                'value' => '3.00',
                'type' => 'decimal',
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::firstOrCreate($setting);
        }

    }
}
