<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'monthly_price',
        'features',
        'max_units',
        'max_active_tasks',
        'role',
    ];

    protected $casts = [
        'features' => 'json',
        'monthly_price' => 'decimal:2',
    ];

    /**
     * Get users subscribed to this plan.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if a feature is included in this plan.
     */
    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? []);
    }
}
