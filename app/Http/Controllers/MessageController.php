<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\MessageThread;
use App\Models\CleaningRequest;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Create or get a message thread for a cleaning request.
     */
    public function createThread(Request $request)
    {
        $validated = $request->validate([
            'cleaning_request_id' => 'required|exists:cleaning_requests,id',
        ]);

        $cleaningRequest = CleaningRequest::findOrFail($validated['cleaning_request_id']);

        // Verify user is owner or assigned cleaner
        if ($request->user()->id != $cleaningRequest->owner_id &&
            $request->user()->id != $cleaningRequest->assigned_cleaner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Find or create thread
        $thread = MessageThread::firstOrCreate(
            ['cleaning_request_id' => $cleaningRequest->id],
            [
                'owner_id' => $cleaningRequest->owner_id,
                'cleaner_id' => $cleaningRequest->assigned_cleaner_id,
            ]
        );

        return response()->json($thread);
    }

    /**
     * Get messages from a thread.
     */
    public function getMessages(Request $request, $thread_id)
    {
        $thread = MessageThread::with('messages.sender')->findOrFail($thread_id);

        // Verify user is owner or cleaner in thread
        if ($request->user()->id != $thread->owner_id &&
            $request->user()->id != $thread->cleaner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Mark unseen messages as read
        Message::where('thread_id', $thread_id)
            ->where('sender_user_id', '!=', $request->user()->id)
            ->where('read_flag', false)
            ->update(['read_flag' => true]);

        return response()->json([
            'thread' => $thread,
            'messages' => $thread->messages,
        ]);
    }

    /**
     * Send a message in a thread.
     */
    public function sendMessage(Request $request, $thread_id)
    {
        $thread = MessageThread::findOrFail($thread_id);

        // Verify user is owner or cleaner in thread
        if ($request->user()->id != $thread->owner_id &&
            $request->user()->id != $thread->cleaner_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'thread_id' => $thread_id,
            'sender_user_id' => $request->user()->id,
            'content' => $validated['content'],
            'read_flag' => false,
        ]);

        return response()->json(
            $message->load('sender'),
            201
        );
    }
}
