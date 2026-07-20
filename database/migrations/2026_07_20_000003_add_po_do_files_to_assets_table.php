<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('po_file_path')->nullable()->after('reference_file_original_name');
            $table->string('po_file_original_name')->nullable()->after('po_file_path');
            $table->string('do_file_path')->nullable()->after('po_file_original_name');
            $table->string('do_file_original_name')->nullable()->after('do_file_path');
        });
    }

    public function down(): void
    {
        Schema::table('assets', fn (Blueprint $table) => $table->dropColumn([
            'po_file_path', 'po_file_original_name', 'do_file_path', 'do_file_original_name',
        ]));
    }
};
