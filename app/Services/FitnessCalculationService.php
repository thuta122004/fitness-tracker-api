<?php

namespace App\Services;

class FitnessCalculationService
{
    public const CALORIES_PER_KG = 7700.0;
    public const KG_TO_LBS = 2.2046226218;
    public const DEFAULT_DURATION_MINUTES = 30;

    /**
     * BMI = Weight (kg) / (Height (m) * Height (m))
     */
    public function calculateBmi(float $weightKg, float $heightMeters): float
    {
        if ($heightMeters <= 0) {
            throw new \InvalidArgumentException('Height must be greater than zero.');
        }

        return round($weightKg / ($heightMeters * $heightMeters), 2);
    }

    /**
     * Calories Burned / Hour = MET * Weight (kg)
     * For a given duration in minutes (default 30): (MET * Weight) * (minutes / 60)
     */
    public function calculateCaloriesBurned(float $metValue, float $weightKg, int $durationMinutes = self::DEFAULT_DURATION_MINUTES): float
    {
        $hourlyCalories = $metValue * $weightKg;
        $calories = $hourlyCalories * ($durationMinutes / 60.0);

        return round($calories, 2);
    }

    /**
     * Weight Lost (kg) = Calories Burned / 7700
     */
    public function calculateWeightLostKg(float $caloriesBurned): float
    {
        return round($caloriesBurned / self::CALORIES_PER_KG, 4);
    }

    /**
     * Convert kilograms to pounds
     */
    public function convertKgToLbs(float $kg): float
    {
        return round($kg * self::KG_TO_LBS, 2);
    }
}
