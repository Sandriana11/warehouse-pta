<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovementDocument extends Model
{
    protected $fillable = ['stock_movement_id', 'document_type', 'file_path', 'original_name', 'mime_type', 'uploaded_by'];

    public function stockMovement(): BelongsTo { return $this->belongsTo(StockMovement::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
