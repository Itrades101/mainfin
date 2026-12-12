<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'investment_plan_id',
        'amount',
        'expected_return',
        'total_return',
        'start_date',
        'end_date',
        'status',
        'auto_reinvest',
        'matured_at',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expected_return' => 'decimal:2',
        'total_return' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'matured_at' => 'datetime',
        'paid_at' => 'datetime',
        'auto_reinvest' => 'boolean',
    ];

    /**
     * Get the user that owns the investment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the investment plan
     */
    public function plan()
    {
        return $this->belongsTo(InvestmentPlan::class, 'investment_plan_id');
    }

    /**
     * Check if investment has matured
     */
    public function hasMatured()
    {
        return Carbon::now()->greaterThanOrEqualTo($this->end_date);
    }

    /**
     * Get days remaining
     */
    public function daysRemaining()
    {
        if ($this->hasMatured()) {
            return 0;
        }
        
        return Carbon::now()->diffInDays($this->end_date);
    }

    /**
     * Get progress percentage
     */
    public function progressPercentage()
    {
        $totalDays = $this->start_date->diffInDays($this->end_date);
        $daysElapsed = $this->start_date->diffInDays(Carbon::now());
        
        if ($totalDays == 0) {
            return 100;
        }
        
        return min(100, ($daysElapsed / $totalDays) * 100);
    }

    /**
     * Scope for active investments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for matured investments
     */
    public function scopeMatured($query)
    {
        return $query->where('end_date', '<=', Carbon::now())
                    ->where('status', 'active');
    }

    /**
     * Scope for completed investments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
