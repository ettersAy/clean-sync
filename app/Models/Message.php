<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'thread_id',
        'sender_user_id',
        'content',
        'read_flag',
    ];

    protected $casts = [
        'read_flag' => 'boolean',
    ];

    /**
     * Get the message thread.
     */
    public function thread()
    {
        return $this->belongsTo(MessageThread::class, 'thread_id');
    }

    /**
     * Get the sender user.
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    /**
     * Mark message as read.
     */
    public function markAsRead()
    {
        $this->update(['read_flag' => true]);
    }
}
