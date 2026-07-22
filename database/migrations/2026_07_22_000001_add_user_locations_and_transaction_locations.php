<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('location_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['location_id', 'user_id']);
            $table->index(['user_id', 'location_id']);
        });

        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('asset_id')->constrained()->nullOnDelete();
            $table->index(['location_id', 'opname_date']);
        });
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('asset_id')->constrained()->nullOnDelete();
            $table->index(['location_id', 'status']);
        });

        DB::table('stock_opnames')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $locationId = DB::table('asset_location')->where('asset_id', $row->asset_id)
                    ->orderByDesc('is_primary')->value('location_id');
                DB::table('stock_opnames')->where('id', $row->id)->update(['location_id' => $locationId]);
            }
        });
        DB::table('borrowings')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $locationId = DB::table('asset_location')->where('asset_id', $row->asset_id)
                    ->orderByDesc('is_primary')->value('location_id');
                DB::table('borrowings')->where('id', $row->id)->update(['location_id' => $locationId]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', fn (Blueprint $table) => $table->dropConstrainedForeignId('location_id'));
        Schema::table('stock_opnames', fn (Blueprint $table) => $table->dropConstrainedForeignId('location_id'));
        Schema::dropIfExists('location_user');
    }
};
