<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movement_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_movement_id')->constrained()->cascadeOnDelete();
            $table->enum('document_type', ['po', 'do']);
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['stock_movement_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movement_documents');
    }
};
