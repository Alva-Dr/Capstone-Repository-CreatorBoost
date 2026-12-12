<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('keywords', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('times_used')->default(0)->after('last_updated');
            $table->dropUnique('keywords_phrase_unique');
            $table->unique(['phrase', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keywords', function (Blueprint $table) {
            $table->dropUnique(['phrase', 'user_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'times_used']);
            $table->unique('phrase');
        });
    }
};