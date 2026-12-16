<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password_plain')->nullable()->after('password');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->string('password_plain')->nullable()->after('password');
        });

        foreach (['users', 'admins'] as $tableName) {
            $rows = DB::table($tableName)->select(['id', 'password'])->get();

            foreach ($rows as $row) {
                $current = (string) $row->password;
                if ($current === '' || preg_match('/^\$2[ayb]\$/', $current) === 1) {
                    continue;
                }

                DB::table($tableName)
                    ->where('id', $row->id)
                    ->update([
                        'password_plain' => $current,
                        'password' => Hash::driver('bcrypt')->make($current),
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('password_plain');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('password_plain');
        });
    }
};
