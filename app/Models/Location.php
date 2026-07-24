<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'address',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class);
    }

    public function assets(): BelongsToMany
    {
        return $this->belongsToMany(Asset::class, 'asset_location')
            ->withPivot([
                'is_primary', 'quantity', 'reserved_quantity',
                'borrowed_quantity', 'minimum_stock',
            ])
            ->withTimestamps();
    }

    public function assetStocks(): HasMany
    {
        return $this->hasMany(AssetLocation::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'location_user')
            ->withPivot('is_primary')->withTimestamps();
    }
}
