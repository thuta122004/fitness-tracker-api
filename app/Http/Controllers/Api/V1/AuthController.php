<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Services\FitnessCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private readonly FitnessCalculationService $calculator
    ) {}

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'start_height'  => ['nullable', 'numeric', 'min:0.5', 'max:3.0'],
            'start_weight'  => ['nullable', 'numeric', 'min:10', 'max:500'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if (isset($validated['start_height'], $validated['start_weight'])) {
            $height = (float) $validated['start_height'];
            $weight = (float) $validated['start_weight'];

            UserProfile::create([
                'user_id'      => $user->id,
                'START_HEIGHT' => $height,
                'START_WEIGHT' => $weight,
                'START_BMI'    => $this->calculator->calculateBmi($weight, $height),
                'UNITS'        => 'KG',
            ]);
        }

        $token = $user->createToken('v1-api-token')->plainTextToken;

        return response()->json([
            'message'    => 'Registration successful.',
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
            'token'      => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid username/email or password.',
            ], 401);
        }

        $token = $user->createToken('v1-api-token')->plainTextToken;

        return response()->json([
            'message'    => 'Login successful.',
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
            'token'      => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ], 200);
    }
}