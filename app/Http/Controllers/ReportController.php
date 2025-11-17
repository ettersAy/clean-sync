<?php

namespace App\Http\Controllers;

use App\Models\CleaningRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Get owner's totals: per-cleaner and total outstanding.
     */
    public function ownerTotals(Request $request, $owner_id)
    {
        if ($request->user()->id != $owner_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Get assigned and completed requests grouped by cleaner
        $totals = CleaningRequest::where('owner_id', $owner_id)
            ->whereIn('status', [CleaningRequest::STATUS_ASSIGNED, CleaningRequest::STATUS_COMPLETED])
            ->select('assigned_cleaner_id', DB::raw('SUM(offered_amount) as total_owed'), 'currency')
            ->groupBy('assigned_cleaner_id', 'currency')
            ->with('assignedCleaner')
            ->get();

        $totalOutstanding = CleaningRequest::where('owner_id', $owner_id)
            ->where('status', CleaningRequest::STATUS_ASSIGNED)
            ->sum('offered_amount');

        return response()->json([
            'per_cleaner_totals' => $totals,
            'total_outstanding' => $totalOutstanding,
            'currency' => 'USD',
        ]);
    }

    /**
     * Get cleaner's totals: per-owner owed.
     */
    public function cleanerTotals(Request $request, $cleaner_id)
    {
        if ($request->user()->id != $cleaner_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Get assigned and completed requests grouped by owner
        $totals = CleaningRequest::where('assigned_cleaner_id', $cleaner_id)
            ->whereIn('status', [CleaningRequest::STATUS_ASSIGNED, CleaningRequest::STATUS_COMPLETED])
            ->select('owner_id', DB::raw('SUM(offered_amount) as total_owed'), 'currency')
            ->groupBy('owner_id', 'currency')
            ->with('owner')
            ->get();

        $totalEarnings = CleaningRequest::where('assigned_cleaner_id', $cleaner_id)
            ->whereIn('status', [CleaningRequest::STATUS_ASSIGNED, CleaningRequest::STATUS_COMPLETED])
            ->sum('offered_amount');

        return response()->json([
            'per_owner_totals' => $totals,
            'total_earnings' => $totalEarnings,
            'currency' => 'USD',
        ]);
    }
}
