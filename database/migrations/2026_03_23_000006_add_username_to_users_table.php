<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 64)->nullable()->unique()->after('email');
        });

        DB::table('users')
            ->select(['id', 'email'])
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    $base = '';

                    if (is_string($user->email) && $user->email !== '') {
                        $base = strtolower(strtok($user->email, '@') ?: '');
                    }

                    $base = preg_replace('/[^a-z0-9_]/', '_', $base ?? '') ?? '';
                    $base = trim($base, '_');

                    if (strlen($base) < 3) {
                        $base = 'user'.$user->id;
                    }

                    $username = $base;

                    $exists = DB::table('users')
                        ->where('username', $username)
                        ->where('id', '!=', $user->id)
                        ->exists();

                    if ($exists) {
                        $username = $base.'_'.$user->id;
                    }

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['username' => $username]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
