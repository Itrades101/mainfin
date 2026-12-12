<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $table = 'withdrawals';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'date' => 'datetime',
    ];

    /**
     * Canonical transaction moment for every user-facing withdrawal screen.
     *
     * Admin bulk generation writes the intended business date to `date`.
     * Some user pages previously read `created_at`, which can drift from the
     * generated business date and show a different day/time. Always prefer
     * `date` when it exists, then fall back to `created_at`.
     */
    public function getTransactionDisplayDateAttribute(): ?Carbon
    {
        if ($this->date instanceof Carbon) {
            return $this->date->copy();
        }

        if (!empty($this->date)) {
            try {
                return Carbon::parse($this->date);
            } catch (\Throwable $e) {
                // Fall through to created_at.
            }
        }

        if ($this->created_at instanceof Carbon) {
            return $this->created_at->copy();
        }

        return !empty($this->created_at) ? Carbon::parse($this->created_at) : null;
    }

    /**
     * Canonical status metadata for a withdrawal — single source of truth.
     *
     * Status values written by App\Http\Controllers\Admin\ManageWithdrawalController::pwithdrawal():
     *   Pending   - user creates the withdrawal
     *   Processed - admin marks Paid
     *   On-hold   - admin places on hold
     *   Rejected  - admin rejects / reverses
     *
     * Every receipt, previewtransfer, plan-detail, transfer-success and email
     * view MUST read from this accessor so an admin status change is reflected
     * on every page that displays the transaction.
     *
     * @return array<string,mixed>
     */
    public function getStatusMetaAttribute()
    {
        $raw = strtolower(trim((string) ($this->status ?? 'Pending')));

        // Processed / Success states (green)
        $success = [
            'key' => 'processed',
            'label' => 'Successful',
            'color' => 'green',
            'pill_class' => 'bg-green-500 text-white',
            'icon' => 'check-circle',
            'headline' => 'Transfer Successful',
            'narrative' => 'You have successfully completed this transfer.',
            'is_success' => true,
            'is_pending' => false,
            'is_on_hold' => false,
            'is_rejected' => false,
        ];

        // Pending states (yellow/blue)
        $pending = [
            'key' => 'pending',
            'label' => 'Pending',
            'color' => 'yellow',
            'pill_class' => 'bg-yellow-500 text-white',
            'icon' => 'clock',
            'headline' => 'Transfer Pending',
            'narrative' => 'Your transfer is currently being processed. We will notify you once it is completed.',
            'is_success' => false,
            'is_pending' => true,
            'is_on_hold' => false,
            'is_rejected' => false,
        ];

        // On-hold (orange)
        $onHold = [
            'key' => 'on-hold',
            'label' => 'On Hold',
            'color' => 'orange',
            'pill_class' => 'bg-orange-500 text-white',
            'icon' => 'pause-circle',
            'headline' => 'Transfer On Hold',
            'narrative' => 'This transfer has been placed on hold by the administrator. Please contact support for more information.',
            'is_success' => false,
            'is_pending' => false,
            'is_on_hold' => true,
            'is_rejected' => false,
        ];

        // Rejected / Cancelled / Failed (red)
        $rejected = [
            'key' => 'rejected',
            'label' => ucfirst($this->status ?: 'Rejected'),
            'color' => 'red',
            'pill_class' => 'bg-red-500 text-white',
            'icon' => 'x-circle',
            'headline' => 'Transfer ' . ucfirst($this->status ?: 'Rejected'),
            'narrative' => 'This transfer was ' . ($this->status ?: 'rejected') . '. The funds have been returned to your account balance.',
            'is_success' => false,
            'is_pending' => false,
            'is_on_hold' => false,
            'is_rejected' => true,
        ];

        // Reversed / Refunded (gray)
        $reversed = [
            'key' => 'reversed',
            'label' => ucfirst($this->status ?: 'Reversed'),
            'color' => 'gray',
            'pill_class' => 'bg-gray-500 text-white',
            'icon' => 'rotate-ccw',
            'headline' => 'Transfer ' . ucfirst($this->status ?: 'Reversed'),
            'narrative' => 'This transfer has been ' . strtolower($this->status ?: 'reversed') . '.',
            'is_success' => false,
            'is_pending' => false,
            'is_on_hold' => false,
            'is_rejected' => true,
        ];

        // Unknown / future status — show what's stored, never fake "Successful"
        $default = [
            'key' => 'unknown',
            'label' => $this->status ? ucfirst($this->status) : 'Pending',
            'color' => 'blue',
            'pill_class' => 'bg-blue-500 text-white',
            'icon' => 'info',
            'headline' => 'Transfer Status: ' . ($this->status ?: 'Pending'),
            'narrative' => 'Current transaction status: ' . ($this->status ?: 'Pending') . '.',
            'is_success' => false,
            'is_pending' => false,
            'is_on_hold' => false,
            'is_rejected' => false,
        ];

        switch ($raw) {
            case 'processed':
            case 'approved':
            case 'success':
            case 'successful':
            case 'completed':
                return $success;

            case 'pending':
            case 'processing':
                return $pending;

            case 'on-hold':
            case 'on hold':
            case 'hold':
                return $onHold;

            case 'cancelled':
            case 'canceled':
            case 'rejected':
            case 'failed':
                return $rejected;

            case 'reversed':
            case 'refunded':
                return $reversed;

            default:
                return $default;
        }
    }

    /**
     * Convenience: return just the human-readable label for the live status.
     * Use as {{ $withdrawal->status_label }}.
     */
    public function getStatusLabelAttribute()
    {
        return $this->status_meta['label'];
    }

    /**
     * Convenience: the Tailwind classes for the status pill.
     * Use as {{ $withdrawal->status_pill_class }}.
     */
    public function getStatusPillClassAttribute()
    {
        return $this->status_meta['pill_class'];
    }

    /**
     * Convenience: lucide icon name for the status.
     */
    public function getStatusIconAttribute()
    {
        return $this->status_meta['icon'];
    }

    public function duser()
    {
        return $this->belongsTo(User::class, 'user');
    }
}
