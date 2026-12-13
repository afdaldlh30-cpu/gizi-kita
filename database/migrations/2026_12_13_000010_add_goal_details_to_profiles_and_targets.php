<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('goal_pace', 20)->nullable()->after('goal');
            $table->decimal('target_weight_kg', 5, 2)->nullable()->after('goal_pace');
        });

        Schema::table('nutrition_targets', function (Blueprint $table) {
            $table->unsignedInteger('tdee_kcal')->nullable()->after('user_id');
            $table->string('goal', 20)->nullable()->after('tdee_kcal');
            $table->integer('calorie_adjustment')->default(0)->after('goal');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['goal_pace', 'target_weight_kg']);
        });

        Schema::table('nutrition_targets', function (Blueprint $table) {
            $table->dropColumn(['tdee_kcal', 'goal', 'calorie_adjustment']);
        });
    }
};
