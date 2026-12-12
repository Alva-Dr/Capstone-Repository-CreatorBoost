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
        Schema::create('video_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('video_id')->nullable()->constrained()->nullOnDelete();
            $table->string('original_name');
            $table->string('disk')->default('local');
            $table->string('disk_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->string('status')->default('pending')->index();
            $table->string('driver')->default('mock');
            $table->text('transcript')->nullable();
            $table->text('summary')->nullable();
            $table->text('description_suggestion')->nullable();
            $table->json('keywords')->nullable();
            $table->json('tags')->nullable();
            $table->json('title_suggestions')->nullable();
            $table->json('topics')->nullable();
            $table->json('scene_labels')->nullable();
            $table->json('metadata')->nullable();
            $table->decimal('confidence', 5, 2)->nullable();
            $table->timestamp('analyzed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_analyses');
    }
};
