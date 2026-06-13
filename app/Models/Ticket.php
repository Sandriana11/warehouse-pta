<?php

namespace App\Models;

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

        'root_cause',
        'action_taken',
        'resolution_summary',

        'attachment',

        'resolved_at',
        'closed_at',
        'closed_by',
        'user_confirmation',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'user_confirmation' => 'boolean',
    ];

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

    public function getResolutionTimeAttribute()
    {
        if (!$this->created_at || !$this->closed_at) {
            return '-';
        }

        return $this->created_at->diffForHumans($this->closed_at, true);
    }

    public function getPriorityBadgeAttribute()
    {
        return match ($this->priority) {
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'critical' => 'dark',
            default => 'secondary',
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
}