<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });

        $users = DB::table('users')->select('id', 'email', 'username')->orderBy('id')->get();
        $existingUsernames = [];

        foreach ($users as $user) {
            if (!empty($user->username)) {
                $existingUsernames[$user->username] = true;
                continue;
            }

            $baseUsername = Str::slug(Str::before($user->email, '@'));
            $baseUsername = $baseUsername !== '' ? $baseUsername : 'user';

            $candidate = $baseUsername;
            $counter = 1;

            while (isset($existingUsernames[$candidate]) || DB::table('users')->where('username', $candidate)->exists()) {
                $counter++;
                $candidate = $baseUsername . $counter;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $candidate]);
            $existingUsernames[$candidate] = true;
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
