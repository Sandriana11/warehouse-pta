<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            $table->string('asset_code')->unique();
            $table->string('asset_name');
            $table->string('serial_number')->nullable()->unique();
            $table->string('model')->nullable();

            $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();

            $table->date('purchase_date')->nullable();
            $table->string('po_number')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->date('warranty_expiry')->nullable();

            $table->enum('status', [
                'active',
                'idle',
                'borrowed',
                'under_maintenance',
                'damaged',
                'lost',
                'disposal'
            ])->default('active');

            $table->enum('condition', [
                'good',
                'minor_issue',
                'damaged'
            ])->default('good');

            $table->text('description')->nullable();
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};