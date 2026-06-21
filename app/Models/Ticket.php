<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'asset_id',
        'user_id',
        'assigned_to',

        'category',
        'title',
        'description',

        'priority',
        'status',
        'progress_started_at',

        'root_cause',
        'action_taken',
        'resolution_summary',

        'attachment',

        'resolved_at',
        'closed_at',
        'closed_by',
        'user_confirmation',

        'cancel_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'progress_started_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'user_confirmation' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getResolutionTimeAttribute()
    {
        if (! $this->progress_started_at) {
            return '-';
        }

        if ($this->status === 'cancelled') {
            return '-';
        }

        $endTime = $this->closed_at ?? $this->resolved_at;

        if (! $endTime) {
            return '-';
        }

        $minutes = $this->calculateBusinessMinutes($this->progress_started_at, $endTime);

       if ($minutes <= 0) {
    return 'Less than 1m';
}

        return $this->formatBusinessDuration($minutes);
    }

    public function getPriorityBadgeAttribute()
    {
        return match ($this->priority) {
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'critical' => 'dark',
            'vip' => 'primary',
            default => 'secondary',
        };
    }

    public function getPriorityLabelAttribute()
    {
        return match ($this->priority) {
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
            'vip' => 'VIP',
            default => '-',
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'open' => 'primary',
            'in_progress' => 'info',
            'pending' => 'warning',
            'escalated' => 'danger',
            'resolved' => 'success',
            'closed' => 'secondary',
            'cancelled' => 'dark',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'pending' => 'Pending',
            'escalated' => 'Escalated',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
            'cancelled' => 'Cancelled',
            default => '-',
        };
    }

    public function getCategoryLabelAttribute()
    {
        return match ($this->category) {
            'hardware' => 'Hardware',
            'software' => 'Software',
            'network' => 'Network',
            'account' => 'Account',
            'microsoft_365' => 'Microsoft 365',
            'printer' => 'Printer',
            'others' => 'Others',
            default => '-',
        };
    }

    public function canBeCancelledByUser()
    {
        return in_array($this->status, [
            'open',
            'in_progress',
            'pending',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS TIME CALCULATION
    |--------------------------------------------------------------------------
    */

    private function calculateBusinessMinutes($start, $end): int
    {
        $start = Carbon::parse($start);
        $end = Carbon::parse($end);

        if ($end->lessThanOrEqualTo($start)) {
            return 0;
        }

        $totalMinutes = 0;
        $current = $start->copy();

        while ($current->lessThan($end)) {
            if (! $current->isWeekend()) {
                $next = $current->copy()->addMinute();

                if ($next->greaterThan($end)) {
                    $next = $end->copy();
                }

                $totalMinutes += $current->diffInMinutes($next);
            }

            $current->addMinute();
        }

        return $totalMinutes;
    }

    private function formatBusinessDuration(int $minutes): string
    {
        $days = intdiv($minutes, 1440);
        $remainingMinutes = $minutes % 1440;
        $hours = intdiv($remainingMinutes, 60);
        $mins = $remainingMinutes % 60;

        $parts = [];

        if ($days > 0) {
            $parts[] = $days . 'd';
        }

        if ($hours > 0) {
            $parts[] = $hours . 'h';
        }

        if ($mins > 0) {
            $parts[] = $mins . 'm';
        }

        return count($parts) > 0 ? implode(' ', $parts) : 'Less than 1m';
    }
}