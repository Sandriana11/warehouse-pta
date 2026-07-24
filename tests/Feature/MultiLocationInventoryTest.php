<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiLocationInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_operational_access_is_limited_but_catalogue_can_show_other_locations(): void
    {
        [$office, $remote] = $this->locations();
        $user = User::factory()->create(['role' => 'user']);
        $user->locations()->attach($office->id, ['is_primary' => true]);
        $officeAsset = $this->asset('OFFICE-1', $office, 5);
        $remoteAsset = $this->asset('REMOTE-1', $remote, 2, 'borrowable');

        $this->actingAs($user)->get(route('assets.index'))
            ->assertOk()->assertSee('OFFICE-1')->assertDontSee('REMOTE-1');
        $this->actingAs($user)->get(route('assets.show', $remoteAsset))->assertForbidden();
        $this->actingAs($user)->get(route('borrowings.create', ['location_scope' => 'other']))
            ->assertOk()->assertSee('REMOTE-1')->assertDontSee('Purchase Price');
    }

    public function test_stock_in_and_out_only_change_selected_location_and_sync_total(): void
    {
        [$office, $remote] = $this->locations();
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->asset('MULTI-1', $office, 5);
        $asset->locations()->attach($remote->id, [
            'is_primary' => false, 'quantity' => 3,
            'reserved_quantity' => 0, 'borrowed_quantity' => 0,
        ]);
        $asset->syncTotalStock();

        $this->actingAs($admin)->post(route('stock-ins.store'), [
            'asset_id' => $asset->id, 'location_id' => $office->id,
            'quantity' => 5, 'movement_date' => now()->toDateString(),
        ])->assertRedirect();

        $this->assertSame(10, AssetLocation::where('asset_id', $asset->id)->where('location_id', $office->id)->value('quantity'));
        $this->assertSame(3, AssetLocation::where('asset_id', $asset->id)->where('location_id', $remote->id)->value('quantity'));
        $this->assertSame(13, $asset->fresh()->current_stock);

        $this->actingAs($admin)->post(route('stock-outs.store'), [
            'asset_id' => $asset->id, 'location_id' => $office->id,
            'quantity' => 2, 'movement_date' => now()->toDateString(), 'purpose' => 'Usage',
        ])->assertRedirect();
        $this->assertSame(8, AssetLocation::where('asset_id', $asset->id)->where('location_id', $office->id)->value('quantity'));
        $this->assertSame(11, $asset->fresh()->current_stock);

        $this->actingAs($admin)->from(route('stock-outs.create'))->post(route('stock-outs.store'), [
            'asset_id' => $asset->id, 'location_id' => $remote->id,
            'quantity' => 4, 'movement_date' => now()->toDateString(), 'purpose' => 'Too much',
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(3, AssetLocation::where('asset_id', $asset->id)->where('location_id', $remote->id)->value('quantity'));
    }

    public function test_cross_location_borrowing_reserves_hands_over_and_returns_quantity(): void
    {
        [$office, $remote] = $this->locations();
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $user->locations()->attach($office->id, ['is_primary' => true]);
        $asset = $this->asset('BORROW-1', $remote, 2, 'borrowable');

        $this->actingAs($user)->post(route('borrowings.store'), [
            'asset_id' => $asset->id, 'source_location_id' => $remote->id,
            'borrower_location_id' => $office->id, 'quantity' => 1,
            'purpose' => 'Project', 'borrow_date' => now()->toDateString(),
            'expected_return_date' => now()->addDay()->toDateString(),
        ])->assertRedirect(route('borrowings.index'));

        $borrowing = Borrowing::firstOrFail();
        $this->actingAs($admin)->post(route('borrowings.approve', $borrowing))->assertRedirect();
        $this->assertSame(1, $this->stock($asset, $remote)->reserved_quantity);

        $this->actingAs($admin)->post(route('borrowings.handover', $borrowing))->assertRedirect();
        $stock = $this->stock($asset, $remote);
        $this->assertSame(0, $stock->reserved_quantity);
        $this->assertSame(1, $stock->borrowed_quantity);

        $this->actingAs($admin)->post(route('borrowings.return', $borrowing), [
            'return_condition' => 'good',
        ])->assertRedirect();
        $this->assertSame(0, $this->stock($asset, $remote)->borrowed_quantity);
        $this->assertSame('returned', $borrowing->fresh()->status);
    }

    public function test_borrower_location_payload_must_belong_to_user(): void
    {
        [$office, $remote] = $this->locations();
        $third = Location::create(['name' => 'Third', 'code' => 'THIRD', 'is_active' => true]);
        $user = User::factory()->create(['role' => 'user']);
        $user->locations()->attach($office->id, ['is_primary' => true]);
        $asset = $this->asset('SECURE-1', $remote, 2, 'borrowable');

        $this->actingAs($user)->post(route('borrowings.store'), [
            'asset_id' => $asset->id, 'source_location_id' => $remote->id,
            'borrower_location_id' => $third->id, 'quantity' => 1,
            'purpose' => 'Invalid', 'borrow_date' => now()->toDateString(),
            'expected_return_date' => now()->addDay()->toDateString(),
        ])->assertForbidden();
        $this->assertDatabaseCount('borrowings', 0);
    }

    private function locations(): array
    {
        return [
            Location::create(['name' => 'Office', 'code' => 'OFF', 'is_active' => true]),
            Location::create(['name' => 'Remote', 'code' => 'REM', 'is_active' => true]),
        ];
    }

    private function asset(string $code, Location $location, int $quantity, string $type = 'consumable'): Asset
    {
        $category = Category::firstOrCreate(['code' => 'TEST'], ['name' => 'Test', 'is_active' => true]);
        $asset = Asset::create([
            'asset_code' => $code, 'asset_name' => $code, 'category_id' => $category->id,
            'current_stock' => $quantity, 'minimum_stock' => 0, 'item_type' => $type,
            'location_id' => $location->id, 'status' => 'active', 'condition' => 'good',
        ]);
        $asset->locations()->attach($location->id, [
            'is_primary' => true, 'quantity' => $quantity,
            'reserved_quantity' => 0, 'borrowed_quantity' => 0,
        ]);
        return $asset;
    }

    private function stock(Asset $asset, Location $location): AssetLocation
    {
        return AssetLocation::where('asset_id', $asset->id)
            ->where('location_id', $location->id)->firstOrFail();
    }
}
