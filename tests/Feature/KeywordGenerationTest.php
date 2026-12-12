<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeywordGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_keywords_are_saved_under_the_authenticated_account(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/keywords', [
            'phrases' => ['davao vlog', 'youtube seo', 'student tips'],
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('keywords', ['phrase' => 'davao vlog', 'user_id' => $user->id]);
        $this->assertDatabaseHas('keywords', ['phrase' => 'youtube seo', 'user_id' => $user->id]);
        $this->assertDatabaseHas('keywords', ['phrase' => 'student tips', 'user_id' => $user->id]);
    }

    public function test_reused_keyword_increments_times_used_instead_of_duplicating(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/keywords', ['phrases' => ['davao vlog']]);
        $this->actingAs($user)->post('/keywords', ['phrases' => ['davao vlog']]);

        $this->assertDatabaseCount('keywords', 1);
        $this->assertDatabaseHas('keywords', [
            'phrase' => 'davao vlog',
            'user_id' => $user->id,
            'times_used' => 2,
        ]);
    }

    public function test_keywords_are_listed_in_recommended_most_used_first(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/keywords', ['phrases' => ['alpha']]);
        $this->actingAs($user)->post('/keywords', ['phrases' => ['alpha', 'beta']]);

        $response = $this->actingAs($user)->getJson('/keywords/recommended');

        $response->assertOk();
        $response->assertJson(['alpha', 'beta']);
    }

    public function test_keywords_are_applied_to_video_tags_after_upload(): void
    {
        $user = User::factory()->create();
        $channel = Channel::factory()->create(['user_id' => $user->id]);
        $video = Video::factory()->create(['channel_id' => $channel->id]);

        $applied = $video->applyKeywordPhrases(['davao vlog', 'youtube seo'], $user->id);

        $this->assertCount(2, $applied);
        $this->assertCount(2, $video->tags);
        $this->assertDatabaseHas('keywords', ['phrase' => 'davao vlog', 'user_id' => $user->id, 'times_used' => 1]);
        $this->assertDatabaseHas('video_tags', [
            'video_id' => $video->id,
            'keyword_id' => $video->tags->firstWhere('phrase', 'davao vlog')->id,
        ]);
    }
}