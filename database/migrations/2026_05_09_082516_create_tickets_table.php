<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {

            $table->id();

            // Ticket Identity
            $table->string('ticket_number')->unique();

            // Relations
            $table->foreignId('asset_id')
                ->nullable()
                ->constrained('assets')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Issue Detail
            $table->string('category')->nullable();
            $table->string('title');
            $table->text('description')->nullable();

            // Priority & Status
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'critical'
            ])->default('medium');

            $table->enum('status', [
                'open',
                'in_progress',
                'pending',
                'escalated',
                'resolved',
                'closed',
                'cancelled'
            ])->default('open');

            // Analysis & Action
            $table->text('root_cause')->nullable();
            $table->text('action_taken')->nullable();
            $table->text('resolution_summary')->nullable();

            // Attachment
            $table->string('attachment')->nullable();

            // Closure
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->foreignId('closed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('user_confirmation')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};