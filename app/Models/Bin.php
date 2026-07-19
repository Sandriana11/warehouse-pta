<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bin extends Model
{
    protected $fillable = [
        'rack_id',
        'bin_code',
        'bin_name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function rack(): BelongsTo
    {
        return $this->belongsTo(Rack::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}