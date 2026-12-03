<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            ['name' => 'Aerobics', 'met_value' => 9.5],
            ['name' => 'Circuits', 'met_value' => 4.3],
            ['name' => 'Cycling',  'met_value' => 7.5],
            ['name' => 'Rowing',   'met_value' => 12.0],
            ['name' => 'Running',  'met_value' => 8.0],
            ['name' => 'Weights',  'met_value' => 5.0],
            ['name' => 'Yoga',     'met_value' => 2.5],
        ];

        foreach ($activities as $activity) {
            Activity::updateOrCreate(
                ['name' => $activity['name']],
                ['met_value' => $activity['met_value']]
            );
        }
    }
}
