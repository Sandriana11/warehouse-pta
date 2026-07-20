<?php

namespace App\Http\Controllers;

use App\Models\StockMovementDocument;
use Illuminate\Support\Facades\Storage;

class StockMovementDocumentController extends Controller
{
    public function show(StockMovementDocument $document)
    {
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);

        return Storage::disk('public')->response($document->file_path, $document->original_name, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => 'inline; filename="'.addslashes($document->original_name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
