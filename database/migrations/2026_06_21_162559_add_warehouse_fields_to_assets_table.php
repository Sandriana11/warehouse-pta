<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {

            $table->foreignId('unit_id')
                ->nullable()
                ->after('brand_id')
                ->constrained('units')
                ->nullOnDelete();

            $table->foreignId('supplier_id')
                ->nullable()
                ->after('unit_id')
                ->constrained('vendors')
                ->nullOnDelete();

            $table->integer('current_stock')
                ->default(0)
                ->after('supplier_id');

            $table->integer('minimum_stock')
                ->default(0)
                ->after('current_stock');

            $table->enum('item_type', [
                'consumable',
                'borrowable'
            ])->default('consumable')
              ->after('minimum_stock');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {

            $table->dropForeign(['unit_id']);
            $table->dropForeign(['supplier_id']);

            $table->dropColumn([
                'unit_id',
                'supplier_id',
                'current_stock',
                'minimum_stock',
                'item_type'
            ]);
        });
    }
};