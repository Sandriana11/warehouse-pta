<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Support\Str;

class Asset extends Model
{
    use LogsActivity;

    protected static function booted(): void
    {
        static::creating(function (Asset $asset) {
            if (!$asset->public_token) {
                do { $asset->public_token = (string) Str::uuid(); }
                while (static::where('public_token', $asset->public_token)->exists());
            }
        });
    }

    protected $fillable = [
        'asset_code',
        'public_token',
        'asset_name',
        'serial_number',
        'model',

        'category_id',
        'brand_id',
        'unit_id',
        'supplier_id',

        'department_id',
        'location_id',
        'warehouse_id',
        'rack_id',
        'bin_id',
        'assigned_user_id',

        'current_stock',
        'minimum_stock',
        'item_type',

        'purchase_date',
        'po_number',
        'purchase_price',
        'warranty_expiry',

        'status',
        'condition',
        'description',
        'photo',
        'reference_file_path',
        'reference_file_original_name',
        'po_file_path',
        'po_file_original_name',
        'do_file_path',
        'do_file_original_name',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'brand_id' => 'integer',
        'unit_id' => 'integer',
        'supplier_id' => 'integer',
        'department_id' => 'integer',
        'location_id' => 'integer',
        'warehouse_id' => 'integer',
        'rack_id' => 'integer',
        'bin_id' => 'integer',
        'assigned_user_id' => 'integer',

        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'purchase_price' => 'decimal:2',

        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG
    |--------------------------------------------------------------------------
    */

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'asset_code',
                'asset_name',
                'model',

                'category_id',
                'brand_id',
                'unit_id',
                'supplier_id',

                'location_id',
                'warehouse_id',
                'rack_id',
                'bin_id',

                'current_stock',
                'minimum_stock',
                'item_type',

                'status',
                'condition',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'supplier_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'asset_location')
            ->withPivot([
                'is_primary', 'quantity', 'reserved_quantity',
                'borrowed_quantity', 'minimum_stock',
            ])->withTimestamps();
    }

    public function locationStocks(): HasMany
    {
        return $this->hasMany(AssetLocation::class);
    }

    public function syncTotalStock(): void
    {
        $this->current_stock = (int) $this->locationStocks()->sum('quantity');
        $this->save();
    }

    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        if ($user->hasGlobalLocationAccess()) return $query;

        return $query->whereHas('locations', fn (Builder $locations) =>
            $locations->whereIn('locations.id', $user->accessibleLocationIds())
        );
    }

    public function isAccessibleBy(User $user): bool
    {
        return $user->hasGlobalLocationAccess() || $this->locations()
            ->whereIn('locations.id', $user->accessibleLocationIds())->exists();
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

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSACTION RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function transfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class);
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isAssignedTo(User $user): bool
    {
        return (int) $this->assigned_user_id === (int) $user->id;
    }

    public function isDamaged(): bool
    {
        return in_array($this->status, [
            'damaged',
            'rusak',
            'repair',
            'maintenance',
            'under_maintenance',
        ], true);
    }

    public function isActive(): bool
    {
        return in_array($this->status, [
            'active',
            'aktif',
            'available',
            'digunakan',
            'idle',
        ], true);
    }

    public function isLowStock(): bool
    {
        return (int) $this->current_stock <= (int) $this->minimum_stock;
    }

    public function isOutOfStock(): bool
    {
        return (int) $this->current_stock <= 0;
    }

    public function getPurchaseYearAttribute(): ?string
    {
        return $this->purchase_date
            ? $this->purchase_date->format('Y')
            : optional($this->created_at)->format('Y');
    }
}
