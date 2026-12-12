<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    private const CLEANUP_CUTOFF = '2026-09-25 00:00:00';

    private const LEGACY_USERS = [
        'admin@creatorboost.test' => [
            'name' => 'Super Admin',
            'is_super_admin' => true,
            'subscription_tier' => 'premium',
            'subscription_status' => 'active',
        ],
        'juan@creatorboost.ph' => [
            'name' => 'Juan Dela Cruz',
            'is_super_admin' => false,
            'subscription_tier' => 'pro',
            'subscription_status' => 'active',
        ],
        'maria@example.com' => [
            'name' => 'Maria Santos',
            'is_super_admin' => false,
            'subscription_tier' => 'free',
            'subscription_status' => 'active',
        ],
        'dax@example.com' => [
            'name' => 'Dax Albaracin',
            'is_super_admin' => false,
            'subscription_tier' => 'premium',
            'subscription_status' => 'active',
        ],
        'sarah@example.com' => [
            'name' => 'Sarah Jane',
            'is_super_admin' => false,
            'subscription_tier' => 'pro',
            'subscription_status' => 'expired',
        ],
        'kenji@example.com' => [
            'name' => 'Kenji Suzuki',
            'is_super_admin' => false,
            'subscription_tier' => 'free',
            'subscription_status' => 'expired',
        ],
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            $rows = DB::table('users')
                ->whereIn('email', array_keys(self::LEGACY_USERS))
                ->where('created_at', '<', self::CLEANUP_CUTOFF)
                ->lockForUpdate()
                ->get();

            $deleteIds = [];

            foreach ($rows as $row) {
                $expected = self::LEGACY_USERS[$row->email] ?? null;
                $matches = $expected !== null
                    && $row->name === $expected['name']
                    && (bool) $row->is_super_admin === $expected['is_super_admin']
                    && $row->subscription_tier === $expected['subscription_tier']
                    && $row->subscription_status === $expected['subscription_status']
                    && $row->created_at === $row->updated_at
                    && $row->youtube_access_token === null
                    && $row->youtube_refresh_token === null
                    && $row->youtube_token_expires_at === null
                    && Hash::check('password', $row->password);

                if (! $matches) {
                    throw new RuntimeException(
                        "Legacy demo account {$row->email} no longer matches the original seeded fixture. Cleanup was stopped."
                    );
                }

                $deleteIds[] = $row->id;
            }

            if ($deleteIds === []) {
                return;
            }

            $deleted = DB::table('users')->whereIn('id', $deleteIds)->delete();

            if ($deleted !== count($deleteIds)) {
                throw new RuntimeException('Legacy demo account cleanup did not delete every verified row.');
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('Legacy seeded demo account cleanup cannot be rolled back safely.');
    }
};
