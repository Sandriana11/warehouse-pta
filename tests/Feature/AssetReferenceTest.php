<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssetReferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_supported_reference_files_inline(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([
            'manual.pdf' => '%PDF-1.4 test',
            'photo.jpg' => "\xFF\xD8\xFF test",
            'photo.jpeg' => "\xFF\xD8\xFF test",
            'diagram.png' => "\x89PNG\r\n\x1a\n test",
        ] as $name => $contents) {
            $path = 'asset-references/'.$name;
            Storage::disk('public')->put($path, $contents);
            $asset = $this->asset([
                'reference_file_path' => $path,
                'reference_file_original_name' => $name,
            ]);

            $this->actingAs($admin)
                ->get(route('assets.reference', $asset))
                ->assertOk()
                ->assertHeader('Content-Disposition', 'inline; filename="'.$name.'"')
                ->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_reference_rejects_unsupported_missing_and_inaccessible_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        Storage::disk('public')->put('asset-references/payload.exe', 'MZ payload');
        $unsupported = $this->asset([
            'reference_file_path' => 'asset-references/payload.exe',
            'reference_file_original_name' => 'payload.exe',
        ]);
        $missing = $this->asset([
            'reference_file_path' => 'asset-references/missing.pdf',
            'reference_file_original_name' => 'missing.pdf',
        ]);

        $this->actingAs($admin)->get(route('assets.reference', $unsupported))->assertStatus(415);
        $this->actingAs($admin)->get(route('assets.reference', $missing))->assertNotFound();
        $this->actingAs($user)->get(route('assets.reference', $unsupported))->assertForbidden();
    }

    private function asset(array $attributes): Asset
    {
        $category = Category::firstOrCreate(
            ['code' => 'REF'],
            ['name' => 'Reference Test', 'is_active' => true]
        );

        return Asset::create(array_merge([
            'asset_code' => 'REF-'.fake()->unique()->numerify('#####'),
            'asset_name' => 'Reference Item',
            'category_id' => $category->id,
            'status' => 'active',
            'condition' => 'good',
        ], $attributes));
    }
}
