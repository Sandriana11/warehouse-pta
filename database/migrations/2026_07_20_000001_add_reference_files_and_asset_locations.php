<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('reference_file_path')->nullable()->after('photo');
            $table->string('reference_file_original_name')->nullable()->after('reference_file_path');
        });

        Schema::create('asset_location', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->unique(['asset_id', 'location_id']);
            $table->index(['location_id', 'is_primary']);
        });

        DB::table('assets')->whereNotNull('location_id')->orderBy('id')->chunkById(500, function ($assets) {
            DB::table('asset_location')->insert($assets->map(fn ($asset) => [
                'asset_id' => $asset->id,
                'location_id' => $asset->location_id,
                'is_primary' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ])->all());
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_location');
        Schema::table('assets', fn (Blueprint $table) => $table->dropColumn([
            'reference_file_path', 'reference_file_original_name',
        ]));
    }
};
