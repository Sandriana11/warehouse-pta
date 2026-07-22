<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Borrowing extends Model
{
    use LogsActivity;
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('borrowing')->logOnly([
            'borrowing_code','user_id','asset_id','location_id','status','borrow_date','return_date',
            'approved_by','approved_at','returned_by','returned_at','return_condition',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = [
        'borrowing_code',
        'user_id',
        'asset_id',
        'location_id',
        'purpose',
        'borrow_date',
        'return_date',
        'status',
        'approved_by',
        'approved_at',
        'returned_by',
        'returned_at',
        'return_condition',
        'return_notes',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'approved_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function location() { return $this->belongsTo(Location::class); }
    public function scopeAccessibleBy(Builder $query, User $user): Builder
    { return $user->hasGlobalLocationAccess() ? $query : $query->whereIn('location_id', $user->accessibleLocationIds()); }
    public function isAccessibleBy(User $user): bool
    { return $user->hasGlobalLocationAccess() || in_array((int) $this->location_id, $user->accessibleLocationIds(), true); }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returner()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}
