<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransferService
{
    public function createTransfer(array $data, int $userId): StockTransfer
    {
        return DB::transaction(function () use ($data, $userId) {
            $asset = Asset::query()->lockForUpdate()->findOrFail($data['asset_id']);
            $locationIds = collect([$data['from_location_id'], $data['to_location_id']])
                ->map(fn ($id) => (int) $id)->sort()->values();

            $stocks = AssetLocation::query()->where('asset_id', $asset->id)
                ->whereIn('location_id', $locationIds)->orderBy('location_id')
                ->lockForUpdate()->get()->keyBy('location_id');
            $source = $stocks->get((int) $data['from_location_id']);
            if (!$source) {
                throw ValidationException::withMessages([
                    'from_location_id' => 'Asset tidak tersedia di lokasi asal.',
                ]);
            }

            $available = $source->available_quantity;
            if ((int) $data['quantity'] > $available) {
                $locationName = $source->location()->value('name') ?? 'lokasi asal';
                throw ValidationException::withMessages([
                    'quantity' => "Stock tidak mencukupi di lokasi {$locationName}. Tersedia {$available} unit.",
                ]);
            }

            $destination = $stocks->get((int) $data['to_location_id'])
                ?? AssetLocation::query()->create([
                    'asset_id' => $asset->id,
                    'location_id' => $data['to_location_id'],
                    'is_primary' => false,
                    'quantity' => 0,
                    'reserved_quantity' => 0,
                    'borrowed_quantity' => 0,
                ]);

            $quantity = (int) $data['quantity'];
            $sourceBefore = (int) $source->quantity;
            $destinationBefore = (int) $destination->quantity;
            $source->update(['quantity' => $sourceBefore - $quantity]);
            $destination->update(['quantity' => $destinationBefore + $quantity]);

            $transfer = StockTransfer::create([
                ...$data,
                'transfer_number' => $this->nextNumber(),
                'quantity' => $quantity,
                'status' => 'completed',
                'notes' => $data['reason'],
                'created_by' => $userId,
                'completed_by' => $userId,
                'completed_at' => now(),
            ]);

            $movementData = [
                'asset_id' => $asset->id,
                'stock_transfer_id' => $transfer->id,
                'quantity' => $quantity,
                'reference_number' => $transfer->transfer_number,
                'movement_date' => $data['transfer_date'],
                'purpose' => $data['reason'],
                'created_by' => $userId,
            ];
            StockMovement::create($movementData + [
                'movement_number' => $transfer->transfer_number.'-OUT',
                'movement_type' => 'transfer_out',
                'location_id' => $source->location_id,
                'stock_before' => $sourceBefore,
                'stock_after' => $sourceBefore - $quantity,
                'notes' => "Transfer out to location #{$destination->location_id}",
            ]);
            StockMovement::create($movementData + [
                'movement_number' => $transfer->transfer_number.'-IN',
                'movement_type' => 'transfer_in',
                'location_id' => $destination->location_id,
                'stock_before' => $destinationBefore,
                'stock_after' => $destinationBefore + $quantity,
                'notes' => "Transfer in from location #{$source->location_id}",
            ]);

            $asset->syncTotalStock();
            activity('stock-transfer')->performedOn($transfer)->causedBy($userId)
                ->event('transfer_completed')->withProperties([
                    'transfer_number' => $transfer->transfer_number,
                    'asset_id' => $asset->id,
                    'from_location_id' => $source->location_id,
                    'to_location_id' => $destination->location_id,
                    'quantity' => $quantity,
                ])->log('transfer_completed');

            return $transfer;
        }, 3);
    }

    private function nextNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('stock_transfer_sequences')->insertOrIgnore([
            'year' => $year, 'next_number' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $sequence = DB::table('stock_transfer_sequences')->where('year', $year)->lockForUpdate()->first();
        $number = (int) $sequence->next_number;
        DB::table('stock_transfer_sequences')->where('year', $year)
            ->update(['next_number' => $number + 1, 'updated_at' => now()]);

        return sprintf('TRF-%d-%05d', $year, $number);
    }
}
