<?php

namespace App\Http\Controllers;

use App\Models\CleaningRequest;
use App\Models\Unit;
use App\Models\MessageThread;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CleaningRequestController extends Controller
{
    /**
     * Create a new cleaning request.
     */
    public function store(Request $request, $owner_id)
    {
        if ($request->user()->id != $owner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'requested_start' => 'required|date_format:Y-m-d\TH:i:s|after:now',
            'requested_end' => 'required|date_format:Y-m-d\TH:i:s|after:requested_start',
            'offered_amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'instructions' => 'nullable|string',
            'tags' => 'nullable|json',
        ]);

        // Verify unit belongs to owner
        $unit = Unit::findOrFail($validated['unit_id']);
        if ($unit->owner_id != $owner_id) {
            return response()->json(['message' => 'Unit does not belong to this owner'], 403);
        }

        $cleaningRequest = CleaningRequest::create([
            ...$validated,
            'owner_id' => $owner_id,
            'currency' => $validated['currency'] ?? 'USD',
            'status' => CleaningRequest::STATUS_OPEN,
        ]);

        // Log audit event
        AuditLog::create([
            'actor_user_id' => $request->user()->id,
            'action_type' => 'cleaning_request_created',
            'payload' => $cleaningRequest->toArray(),
            'auditable_type' => CleaningRequest::class,
            'auditable_id' => $cleaningRequest->id,
        ]);

        return response()->json($cleaningRequest->load('unit'), 201);
    }

    /**
     * Get owner's cleaning requests.
     */
    public function ownerRequests(Request $request, $owner_id)
    {
        if ($request->user()->id != $owner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $requests = CleaningRequest::where('owner_id', $owner_id)
            ->with(['unit', 'assignedCleaner'])
            ->paginate(15);

        return response()->json($requests);
    }

    /**
     * Get open requests for cleaners to browse.
     */
    public function open(Request $request)
    {
        if (!$request->user()->isCleaner()) {
            return response()->json(['message' => 'Only cleaners can view open requests'], 403);
        }

        $query = CleaningRequest::open()
            ->with(['unit', 'owner'])
            ->orderBy('created_at', 'desc');

        // Filters
        if ($request->filled('date_from')) {
            $query->where('requested_start', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('requested_end', '<=', $request->date_to);
        }
        if ($request->filled('min_pay')) {
            $query->where('offered_amount', '>=', $request->min_pay);
        }
        if ($request->filled('max_pay')) {
            $query->where('offered_amount', '<=', $request->max_pay);
        }

        $requests = $query->paginate(15);

        return response()->json($requests);
    }

    /**
     * Get single cleaning request.
     */
    public function show(Request $request, $request_id)
    {
        $cleaningRequest = CleaningRequest::with(['unit', 'assignedCleaner', 'owner'])->findOrFail($request_id);

        // Verify user is owner or assigned cleaner
        if ($request->user()->id != $cleaningRequest->owner_id &&
            $request->user()->id != $cleaningRequest->assigned_cleaner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($cleaningRequest);
    }

    /**
     * Accept a cleaning request (atomic assignment).
     */
    public function accept(Request $request, $request_id)
    {
        if (!$request->user()->isCleaner()) {
            return response()->json(['message' => 'Only cleaners can accept requests'], 403);
        }

        try {
            $cleaningRequest = DB::transaction(function () use ($request, $request_id) {
                // Lock the row to prevent race conditions
                $cleaningRequest = CleaningRequest::lockForUpdate()
                    ->findOrFail($request_id);

                // Check if still available
                if (!$cleaningRequest->canBeAccepted()) {
                    throw new \Exception('Request is no longer available');
                }

                // Update status and assign cleaner
                $cleaningRequest->update([
                    'status' => CleaningRequest::STATUS_ASSIGNED,
                    'assigned_cleaner_id' => $request->user()->id,
                ]);

                // Create message thread
                MessageThread::create([
                    'cleaning_request_id' => $cleaningRequest->id,
                    'owner_id' => $cleaningRequest->owner_id,
                    'cleaner_id' => $request->user()->id,
                ]);

                // Log audit event
                AuditLog::create([
                    'actor_user_id' => $request->user()->id,
                    'action_type' => 'cleaning_request_accepted',
                    'payload' => [
                        'cleaner_id' => $request->user()->id,
                        'previous_status' => CleaningRequest::STATUS_OPEN,
                    ],
                    'auditable_type' => CleaningRequest::class,
                    'auditable_id' => $cleaningRequest->id,
                ]);

                return $cleaningRequest->fresh(['unit', 'assignedCleaner']);
            });

            return response()->json($cleaningRequest);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage() ?? 'Failed to accept request',
            ], 409);
        }
    }

    /**
     * Decline a cleaning request.
     */
    public function decline(Request $request, $request_id)
    {
        if (!$request->user()->isCleaner()) {
            return response()->json(['message' => 'Only cleaners can decline requests'], 403);
        }

        $cleaningRequest = CleaningRequest::findOrFail($request_id);

        if ($cleaningRequest->status != CleaningRequest::STATUS_OPEN) {
            return response()->json(['message' => 'Can only decline open requests'], 422);
        }

        // Log audit event for decline
        AuditLog::create([
            'actor_user_id' => $request->user()->id,
            'action_type' => 'cleaning_request_declined',
            'payload' => [],
            'auditable_type' => CleaningRequest::class,
            'auditable_id' => $cleaningRequest->id,
        ]);

        return response()->json([
            'message' => 'Request declined',
            'request' => $cleaningRequest,
        ]);
    }

    /**
     * Mark cleaning request as completed by cleaner.
     */
    public function complete(Request $request, $request_id)
    {
        if (!$request->user()->isCleaner()) {
            return response()->json(['message' => 'Only cleaners can mark requests complete'], 403);
        }

        $cleaningRequest = CleaningRequest::findOrFail($request_id);

        if ($cleaningRequest->assigned_cleaner_id != $request->user()->id) {
            return response()->json(['message' => 'Only assigned cleaner can mark complete'], 403);
        }

        if ($cleaningRequest->status != CleaningRequest::STATUS_ASSIGNED) {
            return response()->json(['message' => 'Only assigned requests can be completed'], 422);
        }

        $cleaningRequest->update(['status' => CleaningRequest::STATUS_COMPLETED]);

        // Log audit event
        AuditLog::create([
            'actor_user_id' => $request->user()->id,
            'action_type' => 'cleaning_request_completed',
            'payload' => [],
            'auditable_type' => CleaningRequest::class,
            'auditable_id' => $cleaningRequest->id,
        ]);

        return response()->json($cleaningRequest);
    }

    /**
     * Owner verifies completion.
     */
    public function verify(Request $request, $request_id)
    {
        if (!$request->user()->isOwner()) {
            return response()->json(['message' => 'Only owners can verify completion'], 403);
        }

        $cleaningRequest = CleaningRequest::findOrFail($request_id);

        if ($cleaningRequest->owner_id != $request->user()->id) {
            return response()->json(['message' => 'Can only verify own requests'], 403);
        }

        // In v1, we just mark as completed; in future might have status like 'verified'
        // For now, completion is the final state
        return response()->json([
            'message' => 'Completion verified',
            'request' => $cleaningRequest->load('unit', 'assignedCleaner'),
        ]);
    }
}
