<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OwnerProfile;
use App\Models\CleanerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users',
            'password' => ['required', Password::defaults()],
            'name' => 'required|string|max:255',
            'role' => 'required|in:owner,cleaner',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255|required_if:role,owner',
            'timezone' => 'nullable|string',
        ]);

        $user = User::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'name' => $validated['name'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
        ]);

        // Create role-specific profile
        if ($validated['role'] === User::ROLE_OWNER) {
            OwnerProfile::create([
                'user_id' => $user->id,
                'company_name' => $validated['company_name'] ?? null,
                'timezone' => $validated['timezone'] ?? 'UTC',
                'default_currency' => 'USD',
            ]);
        } else {
            CleanerProfile::create([
                'user_id' => $user->id,
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user->load($validated['role'] === 'owner' ? 'ownerProfile' : 'cleanerProfile'),
            'token' => $token,
        ], 201);
    }

    /**
     * Login user.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        // Note: Subscription check removed from login to allow users to access renewal
        // Subscription validation will be handled in middleware for protected routes

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user->load($user->role === 'owner' ? 'ownerProfile' : 'cleanerProfile'),
            'token' => $token,
        ]);
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Get authenticated user.
     */
    public function user(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => $user->load(
                $user->role === 'owner' ? 'ownerProfile' : 'cleanerProfile',
                'subscriptionPlan'
            ),
        ]);
    }
}
