<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\BusLocation;
use Illuminate\Database\Seeder;

class BusLocationSeeder extends Seeder
{
    public function run(): void
    {
        $buses = Bus::where('status', 'active')->get();

        foreach ($buses as $bus) {
            // إنشاء موقع حديث للحافلة
            BusLocation::create([
                'bus_id' => $bus->id,
                'latitude' => 24.7136 + (rand(-100, 100) / 10000),
                'longitude' => 46.6753 + (rand(-100, 100) / 10000),
                'created_at' => now(),
            ]);

            // إنشاء سجل مواقع سابقة (للتحليل)
            BusLocation::factory()->count(5)->create([
                'bus_id' => $bus->id,
            ]);
        }
    }
}
