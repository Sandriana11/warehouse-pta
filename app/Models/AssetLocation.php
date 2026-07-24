<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLocation extends Model
{
    protected $table = 'asset_location';

    protected $fillable = [
        'asset_id', 'location_id', 'is_primary', 'quantity',
        'reserved_quantity', 'borrowed_quantity', 'minimum_stock',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'borrowed_quantity' => 'integer',
        'minimum_stock' => 'integer',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function getAvailableQuantityAttribute(): int
    {
        return max(0, $this->quantity - $this->reserved_quantity - $this->borrowed_quantity);
    }
}
