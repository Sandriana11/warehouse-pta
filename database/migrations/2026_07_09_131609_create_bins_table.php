<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bins', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rack_id')
                ->constrained('racks')
                ->cascadeOnDelete();

            $table->string('bin_code', 20);
            $table->string('bin_name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(
                ['rack_id', 'bin_code'],
                'bins_rack_code_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bins');
    }
};