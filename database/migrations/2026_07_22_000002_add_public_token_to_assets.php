<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assets', fn (Blueprint $table) => $table->uuid('public_token')->nullable()->unique()->after('asset_code'));
        DB::table('assets')->whereNull('public_token')->orderBy('id')->chunkById(500, function ($assets) {
            foreach ($assets as $asset) {
                do { $token = (string) Str::uuid(); }
                while (DB::table('assets')->where('public_token', $token)->exists());
                DB::table('assets')->where('id', $asset->id)->update(['public_token' => $token]);
            }
        });
    }
    public function down(): void
    {
        Schema::table('assets', fn (Blueprint $table) => $table->dropColumn('public_token'));
    }
};
