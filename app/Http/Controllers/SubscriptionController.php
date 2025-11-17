<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * List all subscription plans.
     */
    public function index(Request $request)
    {
        $role = $request->query('role');

        $query = SubscriptionPlan::query();

        if ($role && in_array($role, ['owner', 'cleaner'])) {
            $query->where('role', $role);
        }

        $plans = $query->orderBy('monthly_price', 'asc')->get();

        return response()->json($plans);
    }

    /**
     * Subscribe a user to a plan.
     */
    public function subscribe(Request $request, $user_id)
    {
        // Only the user themselves or admin can subscribe
        if ($request->user()->id != $user_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'months' => 'nullable|integer|min:1|max:12',
        ]);

        $user = User::findOrFail($user_id);
        $plan = SubscriptionPlan::findOrFail($validated['plan_id']);

        // Verify plan is for user's role
        if ($plan->role !== $user->role) {
            return response()->json([
                'message' => 'This plan is not available for your role',
            ], 422);
        }

        $months = $validated['months'] ?? 1;
        $expiryDate = Carbon::now()->addMonths($months);

        $user->update([
            'subscription_plan_id' => $plan->id,
            'subscription_expires_at' => $expiryDate,
        ]);

        return response()->json([
            'message' => 'Subscription updated successfully',
            'user' => $user->fresh(['subscriptionPlan']),
            'expires_at' => $expiryDate->toIso8601String(),
        ]);
    }
}
