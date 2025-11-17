<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'full_address',
        'unit_code',
        'photos',
        'default_rate',
        'typical_duration_minutes',
        'notes',
        'active_flag',
    ];

    protected $casts = [
        'photos' => 'json',
        'active_flag' => 'boolean',
        'default_rate' => 'decimal:2',
    ];

    /**
     * Get the owner this unit belongs to.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get cleaning requests for this unit.
     */
    public function cleaningRequests()
    {
        return $this->hasMany(CleaningRequest::class);
    }

    /**
     * Scope: Only active units.
     */
    public function scopeActive($query)
    {
        return $query->where('active_flag', true);
    }
}
