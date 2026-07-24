<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_transfers', function (Blueprint $table) {
            $table->string('transfer_number')->nullable()->unique()->after('id');
            $table->unsignedInteger('quantity')->nullable()->after('to_location_id');
            $table->text('reason')->nullable()->after('quantity');
            $table->string('reference_number')->nullable()->after('reason');
            $table->string('attachment_path')->nullable()->after('reference_number');
            $table->string('attachment_original_name')->nullable()->after('attachment_path');
            $table->string('attachment_mime')->nullable()->after('attachment_original_name');
            $table->unsignedBigInteger('attachment_size')->nullable()->after('attachment_mime');
            $table->string('status', 30)->default('completed')->after('attachment_size');
            $table->foreignId('completed_by')->nullable()->after('created_by')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable()->after('completed_by');
            $table->foreignId('cancelled_by')->nullable()->after('completed_at')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            $table->index(['asset_id', 'status']);
            $table->index(['from_location_id', 'created_at']);
            $table->index(['to_location_id', 'created_at']);
        });

        Schema::create('stock_transfer_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('next_number')->default(1);
            $table->timestamps();
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreignId('stock_transfer_id')->nullable()->after('asset_id')
                ->constrained('asset_transfers')->nullOnDelete();
            $table->index(['stock_transfer_id', 'movement_type']);
        });

        DB::table('asset_transfers')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $year = substr((string) ($row->transfer_date ?: $row->created_at), 0, 4) ?: now()->format('Y');
                DB::table('asset_transfers')->where('id', $row->id)->update([
                    'transfer_number' => sprintf('LEGACY-%s-%05d', $year, $row->id),
                    'quantity' => 1,
                    'reason' => $row->notes ?: 'Legacy asset assignment transfer',
                    'status' => 'completed',
                    'completed_by' => $row->created_by,
                    'completed_at' => $row->created_at,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign(['stock_transfer_id']);
            $table->dropIndex(['stock_transfer_id', 'movement_type']);
            $table->dropColumn('stock_transfer_id');
        });
        Schema::dropIfExists('stock_transfer_sequences');
        Schema::table('asset_transfers', function (Blueprint $table) {
            $table->dropForeign(['completed_by']);
            $table->dropForeign(['cancelled_by']);
            $table->dropIndex(['asset_id', 'status']);
            $table->dropIndex(['from_location_id', 'created_at']);
            $table->dropIndex(['to_location_id', 'created_at']);
            $table->dropUnique(['transfer_number']);
            $table->dropColumn([
                'transfer_number', 'quantity', 'reason', 'reference_number',
                'attachment_path', 'attachment_original_name', 'attachment_mime',
                'attachment_size', 'status', 'completed_by', 'completed_at',
                'cancelled_by', 'cancelled_at', 'cancellation_reason',
            ]);
        });
    }
};
