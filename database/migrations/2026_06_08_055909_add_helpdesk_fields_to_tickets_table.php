<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'category')) {
                $table->string('category')->nullable()->after('assigned_to');
            }

            if (!Schema::hasColumn('tickets', 'root_cause')) {
                $table->text('root_cause')->nullable()->after('status');
            }

            if (!Schema::hasColumn('tickets', 'action_taken')) {
                $table->text('action_taken')->nullable()->after('root_cause');
            }

            if (!Schema::hasColumn('tickets', 'resolution_summary')) {
                $table->text('resolution_summary')->nullable()->after('action_taken');
            }

            if (!Schema::hasColumn('tickets', 'closed_at')) {
                $table->timestamp('closed_at')->nullable()->after('resolved_at');
            }

            if (!Schema::hasColumn('tickets', 'closed_by')) {
                $table->foreignId('closed_by')
                    ->nullable()
                    ->after('closed_at')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('tickets', 'user_confirmation')) {
                $table->boolean('user_confirmation')->default(false)->after('closed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'closed_by')) {
                $table->dropConstrainedForeignId('closed_by');
            }

            $table->dropColumn([
                'category',
                'root_cause',
                'action_taken',
                'resolution_summary',
                'closed_at',
                'user_confirmation',
            ]);
        });
    }
};