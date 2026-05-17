<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        // Fill nulls before removing nullable — uses email prefix as fallback handler
        DB::table('users')
            ->whereNull('handler')
            ->get(['id', 'email'])
            ->each(function ($user) {
                $base = Str::slug(Str::before($user->email, '@'));
                $handler = $base;
                $i = 1;
                while (DB::table('users')->where('handler', $handler)->where('id', '!=', $user->id)->exists()) {
                    $handler = $base . $i++;
                }
                DB::table('users')->where('id', $user->id)->update(['handler' => $handler]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->string('handler')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('handler')->nullable()->change();
        });
    }
};
