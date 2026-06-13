<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Asset extends Model
{
    use LogsActivity;

    protected $fillable = [
        'asset_code',
        'asset_name',
        'serial_number',
        'model',

        'category_id',
        'brand_id',
        'department_id',
        'location_id',

        'assigned_user_id',

        'purchase_date',
        'po_number',
        'purchase_price',
        'warranty_expiry',

        'status',
        'condition',
        'description',
        'photo',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'asset_code',
                'asset_name',
                'status',
                'condition',
                'location_id',
                'department_id',
                'assigned_user_id',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function transfers()
    {
        return $this->hasMany(AssetTransfer::class);
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function borrowings()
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
        ]);
    }

    public function isActive(): bool
    {
        return in_array($this->status, [
            'active',
            'aktif',
            'available',
            'digunakan',
            'idle',
        ]);
    }

    public function getPurchaseYearAttribute()
    {
        return $this->purchase_date
            ? date('Y', strtotime($this->purchase_date))
            : optional($this->created_at)->format('Y');
    }
}