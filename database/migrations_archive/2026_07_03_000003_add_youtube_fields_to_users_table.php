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
        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('last_synced_at')->nullable()->comment('Last synchronization with YouTube');
            $table->bigInteger('view_time')->nullable()->comment('Total accumulated watch/view time');
            $table->integer('num_shorts_uploaded')->nullable()->comment('Number of Shorts uploaded');
            $table->string('thumbnail_url', 500)->nullable()->comment('URL of the user\'s profile thumbnail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_synced_at', 'view_time', 'num_shorts_uploaded', 'thumbnail_url']);
        });
    }
};
