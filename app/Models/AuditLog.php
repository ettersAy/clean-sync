<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_user_id',
        'action_type',
        'payload',
        'auditable_type',
        'auditable_id',
    ];

    protected $casts = [
        'payload' => 'json',
    ];

    public $timestamps = false;

    /**
     * Get the actor (user who performed the action).
     */
    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    /**
     * Get the polymorphic auditable model.
     */
    public function auditable()
    {
        return $this->morphTo();
    }
}
