<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable()->after('id');
            $table->string('username')->nullable()->after('name');

            $table->foreignId('department_id')
                ->nullable()
                ->after('email')
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('division_id')
                ->nullable()
                ->after('department_id')
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('job_title_id')
                ->nullable()
                ->after('division_id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('job_title_id');
            $table->dropConstrainedForeignId('division_id');
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['nip', 'username']);
        });
    }
};