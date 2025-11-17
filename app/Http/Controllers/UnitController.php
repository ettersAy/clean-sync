<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UnitController extends Controller
{
    /**
     * List units for an owner.
     */
    public function index(Request $request, $owner_id)
    {
        if ($request->user()->id != $owner_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $units = Unit::where('owner_id', $owner_id)
            ->paginate(15);

        return response()->json($units);
    }

    /**
     * Create a new unit.
     */
    public function store(Request $request, $owner_id)
    {
        if ($request->user()->id != $owner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'full_address' => 'required|string|max:500',
            'unit_code' => 'required|string|max:50',
            'photos' => 'nullable|json',
            'default_rate' => 'required|numeric|min:0',
            'typical_duration_minutes' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check unique constraint
        $existing = Unit::where('owner_id', $owner_id)
            ->where('unit_code', $validated['unit_code'])
            ->exists();

        if ($existing) {
            return response()->json([
                'message' => 'Unit code already exists for this owner',
                'errors' => ['unit_code' => ['Unit code must be unique']]
            ], 422);
        }

        $unit = Unit::create([
            ...$validated,
            'owner_id' => $owner_id,
            'active_flag' => true,
        ]);

        return response()->json($unit, 201);
    }

    /**
     * Update a unit.
     */
    public function update(Request $request, $unit_id)
    {
        $unit = Unit::findOrFail($unit_id);

        if ($request->user()->id != $unit->owner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'full_address' => 'string|max:500',
            'photos' => 'nullable|json',
            'default_rate' => 'numeric|min:0',
            'typical_duration_minutes' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $unit->update($validated);

        return response()->json($unit);
    }

    /**
     * Deactivate a unit.
     */
    public function destroy(Request $request, $unit_id)
    {
        $unit = Unit::findOrFail($unit_id);

        if ($request->user()->id != $unit->owner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $unit->update(['active_flag' => false]);

        return response()->json(['message' => 'Unit deactivated']);
    }
}
