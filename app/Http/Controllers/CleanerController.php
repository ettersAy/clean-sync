<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CleanerController extends Controller
{
    /**
     * Get cleaner dashboard data.
     */
    public function dashboard(Request $request)
    {
        $cleaner = $request->user();

        if ($cleaner->role !== 'cleaner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Return cleaner-specific dashboard data
        return response()->json([
            'message' => 'Cleaner dashboard',
            'cleaner' => $cleaner,
        ]);
    }
}
