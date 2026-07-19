<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADD FIRST NAME
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('first_name', 100)
                    ->nullable()
                    ->after('id');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | ADD LAST NAME
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('last_name', 100)
                    ->nullable()
                    ->after('first_name');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | COPY EXISTING NAME DATA
        |--------------------------------------------------------------------------
        */

        DB::table('users')
            ->select([
                'id',
                'name',
                'first_name',
                'last_name',
            ])
            ->orderBy('id')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    if (
                        !empty($user->first_name) ||
                        !empty($user->last_name)
                    ) {
                        continue;
                    }

                    $fullName = trim(
                        (string) $user->name
                    );

                    if ($fullName === '') {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update([
                                'first_name' => 'User',
                                'last_name' => '-',
                            ]);

                        continue;
                    }

                    $parts = preg_split(
                        '/\s+/',
                        $fullName,
                        2
                    );

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update([
                            'first_name' => $parts[0],
                            'last_name' => $parts[1] ?? '-',
                        ]);
                }
            });

        /*
        |--------------------------------------------------------------------------
        | REMOVE NIP
        |--------------------------------------------------------------------------
        */

        if (Schema::hasColumn('users', 'nip')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('nip');
            });
        }
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | RESTORE NIP
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('users', 'nip')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nip')
                    ->nullable()
                    ->unique()
                    ->after('id');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVE NEW FIELDS
        |--------------------------------------------------------------------------
        */

        if (Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('last_name');
            });
        }

        if (Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('first_name');
            });
        }
    }
};