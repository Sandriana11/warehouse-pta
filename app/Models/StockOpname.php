<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $fillable = [
        'asset_id',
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
}