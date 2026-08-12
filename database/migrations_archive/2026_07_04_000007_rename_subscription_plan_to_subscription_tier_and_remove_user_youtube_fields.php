<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'subscription_plan') && !Schema::hasColumn('users', 'subscription_tier')) {
                    $table->string('subscription_tier')->default('free')->after('is_super_admin');
                }
            });

            if (Schema::hasColumn('users', 'subscription_plan')) {
                DB::table('users')->whereNotNull('subscription_plan')->update([
                    'subscription_tier' => DB::raw('subscription_plan'),
                ]);
            }

            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'subscription_plan')) {
                    $table->dropColumn('subscription_plan');
                }
                if (Schema::hasColumn('users', 'last_synced_at') || Schema::hasColumn('users', 'view_time') || Schema::hasColumn('users', 'num_shorts_uploaded') || Schema::hasColumn('users', 'thumbnail_url')) {
                    $table->dropColumn(['last_synced_at', 'view_time', 'num_shorts_uploaded', 'thumbnail_url']);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'subscription_plan')) {
                    $table->string('subscription_plan')->default('free')->after('is_super_admin');
                }
                if (!Schema::hasColumn('users', 'last_synced_at')) {
                    $table->dateTime('last_synced_at')->nullable()->comment('Last synchronization with YouTube');
                }
                if (!Schema::hasColumn('users', 'view_time')) {
                    $table->bigInteger('view_time')->nullable()->comment('Total accumulated watch/view time');
                }
                if (!Schema::hasColumn('users', 'num_shorts_uploaded')) {
                    $table->integer('num_shorts_uploaded')->nullable()->comment('Number of Shorts uploaded');
                }
                if (!Schema::hasColumn('users', 'thumbnail_url')) {
                    $table->string('thumbnail_url', 500)->nullable()->comment('URL of the user\'s profile thumbnail');
                }
            });

            if (Schema::hasColumn('users', 'subscription_tier')) {
                DB::table('users')->whereNotNull('subscription_tier')->update([
                    'subscription_plan' => DB::raw('subscription_tier'),
                ]);
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('subscription_tier');
                });
            }
        }
    }
};
