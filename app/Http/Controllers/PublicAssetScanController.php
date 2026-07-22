<?php
namespace App\Http\Controllers;

use App\Models\Asset;

class PublicAssetScanController extends Controller
{
    public function show(string $token)
    {
        $asset = Asset::with(['category:id,name', 'brand:id,name', 'location:id,name', 'locations:id,name',
            'warehouse:id,warehouse_name', 'rack:id,rack_name', 'bin:id,bin_name'])
            ->where('public_token', $token)->firstOrFail();

        return view('assets.public-scan', compact('asset'));
    }
}
