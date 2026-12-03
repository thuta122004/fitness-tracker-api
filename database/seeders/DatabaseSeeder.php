<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ActivitySeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'athlete@kts.local'],
            [
                'name' => 'Fitness User',
                'password' => Hash::make('Password123!'),
            ]
        );

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'START_HEIGHT' => 2.0,
                'START_WEIGHT' => 100.0,
                'START_BMI'    => 25.0,
                'UNITS'        => 'KG',
            ]
        );

        // Seed sample rows matching Annexe B
        ActivityLog::firstOrCreate(
            [
                'user_id'  => $user->id,
                'ACTIVITY' => 'Yoga',
                'DURATION' => 30,
            ],
            [
                'CALORIES_BURNED' => 125.0,
                'WEIGHT_LOST'     => 0.02,
                'UNITS'           => 'KG',
            ]
        );

        ActivityLog::firstOrCreate(
            [
                'user_id'  => $user->id,
                'ACTIVITY' => 'Cycling',
                'DURATION' => 30,
            ],
            [
                'CALORIES_BURNED' => 375.0,
                'WEIGHT_LOST'     => 0.05,
                'UNITS'           => 'KG',
            ]
        );
    }
}
