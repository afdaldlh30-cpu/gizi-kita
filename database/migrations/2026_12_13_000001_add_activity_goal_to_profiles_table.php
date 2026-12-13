<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->enum('activity_level', ['sedentary', 'light', 'moderate', 'active'])->nullable()->after('weight_kg');
            $table->enum('goal', ['lose', 'maintain', 'gain'])->nullable()->after('activity_level');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['activity_level', 'goal']);
        });
    }
};
