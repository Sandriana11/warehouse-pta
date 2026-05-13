<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'asset_id',
        'vendor_id',
        'handled_by',
        'maintenance_date',
        'title',
        'description',
        'type',
        'status',
        'cost',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}