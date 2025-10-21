<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'stripe_session_id',
        'stripe_customer_id',
        'stripe_subscription_id',
        'stripe_payment_intent_id',
        'plan_name',
        'plan_duration',
        'amount',
        'currency',
        'status',
        'payment_method',
        'payment_date',
        'subscription_start',
        'subscription_end',
        'stripe_metadata',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'stripe_metadata' => 'array',
        'payment_date' => 'datetime',
        'subscription_start' => 'datetime',
        'subscription_end' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status === 'completed' && 
               $this->subscription_end && 
               $this->subscription_end->isFuture();
    }

    public function getFormattedAmount(): string
    {
        return '$' . number_format($this->amount, 2);
    }

    public function getPlanDisplayName(): string
    {
        return ucfirst($this->plan_name) . ' Plan';
    }

    public function getDurationDisplayName(): string
    {
        return $this->plan_duration === 'two_year' ? 'Two Years' : 'Annual';
    }
}
