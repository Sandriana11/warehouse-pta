<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('location_user', function (Blueprint $table) {
            $table->boolean('is_primary')->default(false)->after('location_id');
        });

        Schema::table('asset_location', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(0)->after('is_primary');
            $table->unsignedInteger('reserved_quantity')->default(0)->after('quantity');
            $table->unsignedInteger('borrowed_quantity')->default(0)->after('reserved_quantity');
            $table->unsignedInteger('minimum_stock')->nullable()->after('borrowed_quantity');
            $table->index(['location_id', 'quantity']);
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('source_location_id')->nullable()->after('location_id')
                ->constrained('locations')->nullOnDelete();
            $table->foreignId('borrower_location_id')->nullable()->after('source_location_id')
                ->constrained('locations')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1)->after('borrower_location_id');
            $table->date('expected_return_date')->nullable()->after('return_date');
            $table->index(['source_location_id', 'status']);
            $table->index(['borrower_location_id', 'status']);
        });

        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->unsignedInteger('expected_quantity')->nullable()->after('location_id');
            $table->unsignedInteger('actual_quantity')->nullable()->after('expected_quantity');
            $table->integer('quantity_difference')->nullable()->after('actual_quantity');
        });

        DB::table('asset_location')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $asset = DB::table('assets')->where('id', $row->asset_id)->first();
                if (!$asset) continue;

                DB::table('asset_location')->where('id', $row->id)->update([
                    'quantity' => $row->is_primary ? max(0, (int) $asset->current_stock) : 0,
                    'minimum_stock' => $row->is_primary ? max(0, (int) $asset->minimum_stock) : null,
                ]);
            }
        });

        DB::table('location_user')->orderBy('user_id')->get()->groupBy('user_id')
            ->each(function ($rows) {
                $primary = $rows->sortBy('id')->first();
                if ($primary) {
                    DB::table('location_user')->where('id', $primary->id)->update(['is_primary' => true]);
                }
            });

        DB::table('borrowings')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $borrowerLocationId = DB::table('location_user')
                    ->where('user_id', $row->user_id)->orderByDesc('is_primary')
                    ->value('location_id');

                DB::table('borrowings')->where('id', $row->id)->update([
                    'source_location_id' => $row->location_id,
                    'borrower_location_id' => $borrowerLocationId ?: $row->location_id,
                    'expected_return_date' => $row->return_date,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', fn (Blueprint $table) => $table->dropColumn([
            'expected_quantity', 'actual_quantity', 'quantity_difference',
        ]));

        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['source_location_id']);
            $table->dropForeign(['borrower_location_id']);
            $table->dropIndex(['source_location_id', 'status']);
            $table->dropIndex(['borrower_location_id', 'status']);
            $table->dropColumn([
                'source_location_id', 'borrower_location_id', 'quantity', 'expected_return_date',
            ]);
        });

        Schema::table('asset_location', function (Blueprint $table) {
            $table->dropIndex(['location_id', 'quantity']);
            $table->dropColumn(['quantity', 'reserved_quantity', 'borrowed_quantity', 'minimum_stock']);
        });

        Schema::table('location_user', fn (Blueprint $table) => $table->dropColumn('is_primary'));
    }
};
