<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('category_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('approved')->after('user_id');
            $table->decimal('fiber', 8, 2)->nullable()->after('fat');
            $table->decimal('sugar', 8, 2)->nullable()->after('fiber');
            $table->decimal('sodium', 8, 2)->nullable()->after('sugar');

            $table->index('name');
            $table->index(['status', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['status', 'user_id']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['status', 'fiber', 'sugar', 'sodium']);
        });
    }
};
