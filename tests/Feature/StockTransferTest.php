<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\Category;
use App\Models\Location;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_roles_can_access_stock_transfer_routes(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($superAdmin)->get(route('asset-transfers.index'))->assertOk();
        $this->actingAs($admin)->get(route('asset-transfers.index'))->assertOk();
        $this->actingAs($user)->get(route('asset-transfers.index'))->assertForbidden();
        $this->actingAs($user)->post(route('asset-transfers.store'), [])->assertForbidden();
    }

    public function test_successful_transfer_moves_location_stock_without_changing_total(): void
    {
        [$admin, $asset, $office, $warehouse] = $this->fixture(10, 5);

        $payload = [
            'request_token' => (string) \Illuminate\Support\Str::uuid(),
            'asset_id' => $asset->id,
            'from_location_id' => $warehouse->id,
            'to_location_id' => $office->id,
            'quantity' => 2,
            'reason' => 'Permanent allocation',
            'reference_number' => 'REQ-001',
            'transfer_date' => now()->toDateString(),
        ];
        $response = $this->actingAs($admin)->post(route('asset-transfers.store'), $payload);

        $transfer = StockTransfer::firstOrFail();
        $response->assertRedirect(route('asset-transfers.show', $transfer));
        $this->assertMatchesRegularExpression('/^TRF-\d{4}-00001$/', $transfer->transfer_number);
        $this->assertSame(12, $this->stock($asset, $office)->quantity);
        $this->assertSame(3, $this->stock($asset, $warehouse)->quantity);
        $this->assertSame(15, $asset->fresh()->current_stock);
        $this->assertDatabaseHas('stock_movements', [
            'stock_transfer_id' => $transfer->id, 'movement_type' => 'transfer_out',
            'location_id' => $warehouse->id, 'quantity' => 2, 'stock_before' => 5, 'stock_after' => 3,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'stock_transfer_id' => $transfer->id, 'movement_type' => 'transfer_in',
            'location_id' => $office->id, 'quantity' => 2, 'stock_before' => 10, 'stock_after' => 12,
        ]);
        $this->assertDatabaseHas('activity_log', ['event' => 'transfer_completed']);
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()->assertSee('Transfers This Month')->assertSee($transfer->transfer_number);
        $this->actingAs($admin)->get(route('assets.show', $asset))
            ->assertOk()->assertSee($transfer->transfer_number);
        $this->actingAs($admin)->get(route('asset-transfers.export-excel', ['search' => $transfer->transfer_number]))
            ->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)->post(route('asset-transfers.store'), $payload)
            ->assertRedirect(route('asset-transfers.show', $transfer));
        $this->assertDatabaseCount('asset_transfers', 1);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertSame(3, $this->stock($asset, $warehouse)->quantity);
    }

    public function test_insufficient_stock_and_same_location_are_rejected_without_mutation(): void
    {
        [$admin, $asset, $office, $warehouse] = $this->fixture(10, 2);
        $payload = [
            'request_token' => (string) \Illuminate\Support\Str::uuid(),
            'asset_id' => $asset->id, 'from_location_id' => $warehouse->id,
            'to_location_id' => $office->id, 'quantity' => 3,
            'reason' => 'Too much', 'transfer_date' => now()->toDateString(),
        ];
        $this->actingAs($admin)->from(route('asset-transfers.create'))
            ->post(route('asset-transfers.store'), $payload)->assertSessionHasErrors('quantity');
        $this->assertSame(2, $this->stock($asset, $warehouse)->quantity);
        $this->assertDatabaseCount('asset_transfers', 0);
        $this->assertDatabaseCount('stock_movements', 0);

        $payload['from_location_id'] = $office->id;
        $payload['to_location_id'] = $office->id;
        $payload['quantity'] = 1;
        $this->actingAs($admin)->post(route('asset-transfers.store'), $payload)
            ->assertSessionHasErrors('to_location_id');
        $this->assertDatabaseCount('asset_transfers', 0);
    }

    public function test_reserved_and_borrowed_stock_are_not_transferable(): void
    {
        [$admin, $asset, $office, $warehouse] = $this->fixture(0, 5);
        $this->stock($asset, $warehouse)->update(['reserved_quantity' => 2, 'borrowed_quantity' => 1]);

        $this->actingAs($admin)->post(route('asset-transfers.store'), [
            'request_token' => (string) \Illuminate\Support\Str::uuid(),
            'asset_id' => $asset->id, 'from_location_id' => $warehouse->id,
            'to_location_id' => $office->id, 'quantity' => 3,
            'reason' => 'Available only two', 'transfer_date' => now()->toDateString(),
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(5, $this->stock($asset, $warehouse)->quantity);
    }

    public function test_transaction_rolls_back_when_second_movement_fails(): void
    {
        [$admin, $asset, $office, $warehouse] = $this->fixture(10, 5);
        StockMovement::creating(function (StockMovement $movement) {
            if ($movement->movement_type === 'transfer_in') {
                throw new \RuntimeException('Simulated transfer-in failure');
            }
        });

        try {
            $this->actingAs($admin)->post(route('asset-transfers.store'), [
                'request_token' => (string) \Illuminate\Support\Str::uuid(),
                'asset_id' => $asset->id, 'from_location_id' => $warehouse->id,
                'to_location_id' => $office->id, 'quantity' => 2,
                'reason' => 'Rollback test', 'transfer_date' => now()->toDateString(),
            ]);
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated transfer-in failure', $exception->getMessage());
        }

        $this->assertSame(10, $this->stock($asset, $office)->quantity);
        $this->assertSame(5, $this->stock($asset, $warehouse)->quantity);
        $this->assertDatabaseCount('asset_transfers', 0);
        $this->assertDatabaseCount('stock_movements', 0);
        StockMovement::flushEventListeners();
    }

    private function fixture(int $officeQuantity, int $warehouseQuantity): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $office = Location::create(['name' => 'Office', 'code' => 'OFF', 'is_active' => true]);
        $warehouse = Location::create(['name' => 'Warehouse', 'code' => 'WH', 'is_active' => true]);
        $category = Category::create(['name' => 'IT', 'code' => 'IT', 'is_active' => true]);
        $asset = Asset::create([
            'asset_code' => 'TRF-ASSET', 'asset_name' => 'Transfer Asset',
            'category_id' => $category->id, 'current_stock' => $officeQuantity + $warehouseQuantity,
            'location_id' => $office->id, 'status' => 'active', 'condition' => 'good',
        ]);
        foreach ([[$office, $officeQuantity, true], [$warehouse, $warehouseQuantity, false]] as [$location, $quantity, $primary]) {
            $asset->locations()->attach($location->id, [
                'quantity' => $quantity, 'reserved_quantity' => 0,
                'borrowed_quantity' => 0, 'is_primary' => $primary,
            ]);
        }
        return [$admin, $asset, $office, $warehouse];
    }

    private function stock(Asset $asset, Location $location): AssetLocation
    {
        return AssetLocation::where('asset_id', $asset->id)
            ->where('location_id', $location->id)->firstOrFail();
    }
}
