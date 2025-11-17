<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CleaningRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'owner_id',
        'requested_start',
        'requested_end',
        'offered_amount',
        'currency',
        'instructions',
        'tags',
        'status',
        'assigned_cleaner_id',
    ];

    protected $casts = [
        'requested_start' => 'datetime',
        'requested_end' => 'datetime',
        'offered_amount' => 'decimal:2',
        'tags' => 'json',
    ];

    const STATUS_OPEN = 'open';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the unit for this request.
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the owner who created this request.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the assigned cleaner.
     */
    public function assignedCleaner()
    {
        return $this->belongsTo(User::class, 'assigned_cleaner_id');
    }

    /**
     * Get message thread for this request.
     */
    public function messageThread()
    {
        return $this->hasOne(MessageThread::class);
    }

    /**
     * Get audit logs for this request.
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * Scope: Only open requests.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /**
     * Scope: Only assigned requests.
     */
    public function scopeAssigned($query)
    {
        return $query->where('status', self::STATUS_ASSIGNED);
    }

    /**
     * Check if request can be accepted.
     */
    public function canBeAccepted(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }
}
