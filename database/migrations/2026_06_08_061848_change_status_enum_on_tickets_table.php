<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY status ENUM('open','in_progress','pending','escalated','resolved','closed','cancelled') DEFAULT 'open'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY status ENUM('open','in_progress','pending','resolved','closed') DEFAULT 'open'");
    }
};