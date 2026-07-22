<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StockMovementDocument extends Model
{
    use LogsActivity;
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('documents')->logOnly([
            'stock_movement_id','document_type','original_name','mime_type','uploaded_by',
        ])->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = ['stock_movement_id', 'document_type', 'file_path', 'original_name', 'mime_type', 'uploaded_by'];

    public function stockMovement(): BelongsTo { return $this->belongsTo(StockMovement::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
