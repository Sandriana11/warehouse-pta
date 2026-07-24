<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StockTransfer extends Model
{
    use LogsActivity;

    protected $table = 'asset_transfers';

    protected $fillable = [
        'transfer_number', 'request_token', 'asset_id', 'from_location_id', 'to_location_id',
        'quantity', 'reason', 'reference_number', 'attachment_path',
        'attachment_original_name', 'attachment_mime', 'attachment_size',
        'status', 'transfer_date', 'notes', 'created_by', 'completed_by',
        'completed_at', 'cancelled_by', 'cancelled_at', 'cancellation_reason',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'quantity' => 'integer',
        'attachment_size' => 'integer',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('stock-transfer')->logOnly([
            'transfer_number', 'asset_id', 'from_location_id', 'to_location_id',
            'quantity', 'reason', 'reference_number', 'status', 'created_by',
            'completed_by', 'completed_at',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }

    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function fromLocation(): BelongsTo { return $this->belongsTo(Location::class, 'from_location_id'); }
    public function toLocation(): BelongsTo { return $this->belongsTo(Location::class, 'to_location_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function completer(): BelongsTo { return $this->belongsTo(User::class, 'completed_by'); }
    public function canceller(): BelongsTo { return $this->belongsTo(User::class, 'cancelled_by'); }
    public function stockMovements(): HasMany { return $this->hasMany(StockMovement::class); }
}
