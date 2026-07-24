<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StockOpname extends Model
{
    use LogsActivity;
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('stock-opname')->logOnly([
            'asset_id','location_id','checked_by','opname_date','physical_status','condition_status',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = [
        'asset_id',
        'location_id',
        'expected_quantity',
        'actual_quantity',
        'quantity_difference',
        'checked_by',
        'opname_date',
        'physical_status',
        'condition_status',
        'notes',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function location() { return $this->belongsTo(Location::class); }
    public function scopeAccessibleBy(Builder $query, User $user): Builder
    { return $user->hasGlobalLocationAccess() ? $query : $query->whereIn('location_id', $user->accessibleLocationIds()); }
    public function isAccessibleBy(User $user): bool
    { return $user->hasGlobalLocationAccess() || in_array((int) $this->location_id, $user->accessibleLocationIds(), true); }
}
