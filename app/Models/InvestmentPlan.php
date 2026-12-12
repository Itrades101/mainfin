<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'min_amount',
        'max_amount',
        'interest_rate',
        'interest_type',
        'duration_days',
        'status',
        'features',
        'icon',
        'color',
    ];

    protected $casts = [
        'features' => 'array',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    /**
     * Get all investments for this plan
     */
    public function investments()
    {
        return $this->hasMany(Investment::class);
    }

    /**
     * Get active investments for this plan
     */
    public function activeInvestments()
    {
        return $this->hasMany(Investment::class)->where('status', 'active');
    }

    /**
     * Calculate expected return for an amount
     */
    public function calculateReturn($amount)
    {
        if ($this->interest_type === 'percentage') {
            return ($amount * $this->interest_rate) / 100;
        }
        
        return $this->interest_rate;
    }

    /**
     * Calculate total return (principal + interest)
     */
    public function calculateTotalReturn($amount)
    {
        return $amount + $this->calculateReturn($amount);
    }

    /**
     * Scope for active plans
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
