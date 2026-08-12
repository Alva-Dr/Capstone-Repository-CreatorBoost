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
        Schema::create('keywords', function (Blueprint $table) {
            $table->id();
            $table->string('phrase')->unique();
            $table->unsignedBigInteger('search_volume')->nullable();
            $table->unsignedBigInteger('search_low')->nullable();
            $table->decimal('competition_score', 5, 2)->unsigned()->nullable();
            $table->decimal('overall_score', 5, 2)->unsigned()->nullable();
            $table->dateTime('last_updated')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keywords');
    }
};
