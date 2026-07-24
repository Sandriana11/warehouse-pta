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
            'borrowing_code','user_id','asset_id','location_id','source_location_id',
            'borrower_location_id','quantity','status','borrow_date','return_date',
            'approved_by','approved_at','returned_by','returned_at','return_condition',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = [
        'borrowing_code',
        'user_id',
        'asset_id',
        'location_id',
        'source_location_id',
        'borrower_location_id',
        'quantity',
        'purpose',
        'borrow_date',
        'return_date',
        'expected_return_date',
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
        'expected_return_date' => 'date',
        'quantity' => 'integer',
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
    public function sourceLocation() { return $this->belongsTo(Location::class, 'source_location_id'); }
    public function borrowerLocation() { return $this->belongsTo(Location::class, 'borrower_location_id'); }
    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        return $user->hasGlobalLocationAccess()
            ? $query
            : $query->where(fn ($q) => $q->where('user_id', $user->id)
                ->orWhereIn('source_location_id', $user->accessibleLocationIds())
                ->orWhereIn('borrower_location_id', $user->accessibleLocationIds()));
    }
    public function isAccessibleBy(User $user): bool
    {
        return $user->hasGlobalLocationAccess()
            || (int) $this->user_id === (int) $user->id
            || in_array((int) $this->source_location_id, $user->accessibleLocationIds(), true)
            || in_array((int) $this->borrower_location_id, $user->accessibleLocationIds(), true);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returner()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}
