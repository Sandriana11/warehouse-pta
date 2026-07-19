<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->string('movement_number')->unique();

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->restrictOnDelete();

            $table->enum('movement_type', [
                'stock_in',
                'stock_out',
                'adjustment',
                'return',
                'transfer_in',
                'transfer_out',
            ]);

            $table->unsignedInteger('quantity');

            $table->integer('stock_before');
            $table->integer('stock_after');

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->foreignId('rack_id')
                ->nullable()
                ->constrained('racks')
                ->nullOnDelete();

            $table->foreignId('bin_id')
                ->nullable()
                ->constrained('bins')
                ->nullOnDelete();

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('vendors')
                ->nullOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('reference_number')->nullable();
            $table->date('movement_date');

            $table->text('purpose')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index([
                'asset_id',
                'movement_type',
                'movement_date',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};