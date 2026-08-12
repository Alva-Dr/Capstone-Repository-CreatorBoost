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
        Schema::create('optimization_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained()->unique()->cascadeOnDelete();
            $table->boolean('has_high_res_thumbnail')->default(false);
            $table->boolean('has_tags_in_title')->default(false);
            $table->boolean('has_tags_in_description')->default(false);
            $table->boolean('cards_added')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('optimization_checklists');
    }
};
