<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            'Downtown Dubai',
            'Business Bay',
            'DIFC',
            'Dubai World Trade Centre',
            'Jumeirah',
            'Al Barsha',
            'Mirdif',
            'The Springs',
            'Arabian Ranches',
            'Dubai Silicon Oasis',
            'Jumeirah Village Circle',
            'Jumeirah Village Triangle',
            'Dubai Hills Estate',
            'The Greens & Views',
            'Dubai Marina',
            'JBR',
            'Palm Jumeirah',
            'Bluewaters Island',
            'Dubai Creek Harbour',
            'Mina Rashid',
            'Deira',
            'Bur Dubai',
            'Al Karama',
            'Al Satwa',
            'Al Qusais',
            'Sheikh Zayed Road',
            'Al Rigga',
            'Al Muraqqabat',
            'Al Quoz',
            'Dubai Internet City',
            'Dubai Media City',
            'Dubai Knowledge Park',
            'Dubai Healthcare City',
            'Dubai South',
            'Jebel Ali Free Zone',
            'City Walk',
            'Al Wasl',
            'Global Village',
            'Expo City Dubai',
        ];

        foreach ($areas as $areaName) {
            Area::updateOrCreate(
                ['name' => $areaName],
                [
                    'country_id' => 1,
                    'city_id' => 1,
                    'status' => 1, // Assuming active by default
                ]
            );
        }
    }
}
