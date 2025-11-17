<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Get owner dashboard data.
     */
    public function dashboard(Request $request)
    {
        $owner = $request->user();

        if ($owner->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Return owner-specific dashboard data
        return response()->json([
            'message' => 'Owner dashboard',
            'owner' => $owner,
        ]);
    }
}
