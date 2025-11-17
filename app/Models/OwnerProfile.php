<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'default_currency',
        'timezone',
    ];

    /**
     * Get the user this profile belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the owner's units.
     */
    public function units()
    {
        return $this->hasManyThrough(Unit::class, User::class, 'id', 'owner_id');
    }

    /**
     * Get the owner's cleaning requests.
     */
    public function cleaningRequests()
    {
        return $this->hasManyThrough(CleaningRequest::class, User::class, 'id', 'owner_id');
    }
}
