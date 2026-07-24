<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StockMovement extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('stock')->logOnly([
            'movement_number','asset_id','movement_type','quantity','stock_before','stock_after','location_id',
            'supplier_id','department_id','reference_number','movement_date','created_by',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = [
        'movement_number',
        'asset_id',
        'stock_transfer_id',
        'movement_type',
        'quantity',
        'stock_before',
        'stock_after',
        'location_id',
        'warehouse_id',
        'rack_id',
        'bin_id',
        'supplier_id',
        'department_id',
        'reference_number',
        'movement_date',
        'purpose',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'movement_date' => 'date',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function stockTransfer(): BelongsTo
    {
        return $this->belongsTo(StockTransfer::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function rack(): BelongsTo
    {
        return $this->belongsTo(Rack::class);
    }

    public function bin(): BelongsTo
    {
        return $this->belongsTo(Bin::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'supplier_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StockMovementDocument::class);
    }

    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        return $user->hasGlobalLocationAccess() ? $query : $query->whereIn('location_id', $user->accessibleLocationIds());
    }

    public function isAccessibleBy(User $user): bool
    {
        return $user->hasGlobalLocationAccess() || in_array((int) $this->location_id, $user->accessibleLocationIds(), true);
    }
}
