<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CleanerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'base_location_lat',
        'base_location_lng',
        'service_area_geo',
        'availability',
        'skills_tags',
    ];

    protected $casts = [
        'service_area_geo' => 'json',
        'availability' => 'json',
        'skills_tags' => 'json',
    ];

    /**
     * Get the user this profile belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cleaner's assigned cleaning requests.
     */
    public function assignedRequests()
    {
        return $this->hasManyThrough(
            CleaningRequest::class,
            User::class,
            'id',
            'assigned_cleaner_id'
        );
    }
}
