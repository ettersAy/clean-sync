<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'cleaning_request_id',
        'owner_id',
        'cleaner_id',
    ];

    /**
     * Get the cleaning request this thread belongs to.
     */
    public function cleaningRequest()
    {
        return $this->belongsTo(CleaningRequest::class);
    }

    /**
     * Get the owner user.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the cleaner user.
     */
    public function cleaner()
    {
        return $this->belongsTo(User::class, 'cleaner_id');
    }

    /**
     * Get messages in this thread.
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'thread_id')->orderBy('created_at', 'asc');
    }
}
