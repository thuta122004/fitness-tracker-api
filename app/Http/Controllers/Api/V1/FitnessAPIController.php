<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\UserProfile;
use App\Services\FitnessCalculationService;
use Illuminate\Http\Request;

class FitnessAPIController extends Controller
{
    public function __construct(
        private readonly FitnessCalculationService $calculator
    ) {}

    /**
     * Store or update starting height (m) and weight (kg) in KG and calculate starting BMI.
     */
    public function setProfile(Request $request)
    {
        $validated = $request->validate([
            'start_height' => ['required', 'numeric', 'min:0.5', 'max:3.0'],
            'start_weight' => ['required', 'numeric', 'min:10', 'max:500'],
        ]);

        $height = (float) $validated['start_height'];
        $weight = (float) $validated['start_weight'];
        $startBmi = $this->calculator->calculateBmi($weight, $height);

        $profile = UserProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'START_HEIGHT' => $height,
                'START_WEIGHT' => $weight,
                'START_BMI'    => $startBmi,
                'UNITS'        => 'KG',
            ]
        );

        return response()->json([
            'message' => 'Starting profile saved.',
            'profile' => $profile,
        ], 200);
    }

    /**
     * Return available exercise activities and their MET values.
     */
    public function activities()
    {
        return response()->json([
            'activities' => Activity::orderBy('name')->get(),
        ], 200);
    }

    /**
     * Calculate 30-minute calories burned and weight lost (kg) and save to activity_logs.
     */
    public function logActivity(Request $request)
    {
        $validated = $request->validate([
            'activity_name' => ['required', 'string', 'exists:activities,name'],
        ]);

        $user = $request->user();
        $profile = UserProfile::where('user_id', $user->id)->first();

        if (! $profile) {
            return response()->json([
                'message' => 'Please set your starting height and weight profile first.',
            ], 422);
        }

        $activity = Activity::where('name', $validated['activity_name'])->firstOrFail();
        $duration = FitnessCalculationService::DEFAULT_DURATION_MINUTES; // 30 mins in v1

        $caloriesBurned = $this->calculator->calculateCaloriesBurned(
            (float) $activity->met_value,
            (float) $profile->START_WEIGHT,
            $duration
        );

        $weightLostKg = $this->calculator->calculateWeightLostKg($caloriesBurned);

        $log = ActivityLog::create([
            'user_id'         => $user->id,
            'ACTIVITY'        => $activity->name,
            'DURATION'        => $duration,
            'CALORIES_BURNED' => $caloriesBurned,
            'WEIGHT_LOST'     => $weightLostKg,
            'UNITS'           => 'KG',
        ]);

        return response()->json([
            'message'          => 'Activity calculated and logged for 30 minutes.',
            'calories_burned'  => $caloriesBurned,
            'weight_lost_kg'   => $weightLostKg,
            'activity_log'     => $log,
        ], 201);
    }

    /**
     * Retrieve stored activity logs and summary statistics for v1.
     */
    public function activityLog(Request $request)
    {
        $user = $request->user();
        $profile = UserProfile::where('user_id', $user->id)->first();

        if (! $profile) {
            return response()->json([
                'message' => 'User profile not found.',
            ], 404);
        }

        $logs = ActivityLog::where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        $totalDuration = (int) $logs->sum('DURATION');
        $totalCaloriesBurned = round((float) $logs->sum('CALORIES_BURNED'), 2);
        $totalWeightLostKg = round((float) $logs->sum('WEIGHT_LOST'), 4);
        $totalWeightLostLbs = $this->calculator->convertKgToLbs($totalWeightLostKg);

        $currentWeightKg = max(0.0, (float) $profile->START_WEIGHT - $totalWeightLostKg);
        $newBmi = $this->calculator->calculateBmi($currentWeightKg, (float) $profile->START_HEIGHT);

        return response()->json([
            'summary' => [
                'total_activity_duration_minutes' => $totalDuration,
                'total_calories_burned'           => $totalCaloriesBurned,
                'starting_weight_kg'              => (float) $profile->START_WEIGHT,
                'starting_bmi'                    => (float) $profile->START_BMI,
                'total_weight_lost_kg'            => $totalWeightLostKg,
                'total_weight_lost_lbs'           => $totalWeightLostLbs,
                'new_bmi'                         => $newBmi,
                'units'                           => 'KG',
            ],
            'activities' => $logs,
        ], 200);
    }
}
