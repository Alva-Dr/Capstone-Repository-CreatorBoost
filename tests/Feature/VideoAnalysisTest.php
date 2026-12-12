<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VideoAnalysis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoAnalysisTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_analyze_an_uploaded_video(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/video-analysis', [
            'video' => UploadedFile::fake()->create('davao-street-food.mp4', 2048, 'video/mp4'),
            'title' => 'Davao Street Food Tour 2026',
            'description' => 'A beginner-friendly street food tour around Davao City.',
            'category' => 'Food & Cooking',
            'transcript' => 'Today we explore the best street food in Davao City. We start with grilled seafood and finish with durian desserts.',
            'language' => 'en',
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'analysis' => [
                    'keywords',
                    'tags',
                    'title_suggestions',
                    'description',
                    'summary',
                    'confidence',
                    'driver',
                ],
            ]);

        $this->assertDatabaseHas('video_analyses', [
            'user_id' => $user->id,
            'status' => 'completed',
            'driver' => 'mock',
        ]);

        $analysis = VideoAnalysis::firstOrFail();

        $this->assertNotEmpty($analysis->keywords);
        $this->assertNotEmpty($analysis->tags);
        $this->assertNotEmpty($analysis->title_suggestions);
        $this->assertNotNull($analysis->transcript);
        Storage::disk('local')->assertExists($analysis->disk_path);
    }

    public function test_guest_cannot_analyze_a_video(): void
    {
        $this->postJson('/video-analysis', [])
            ->assertUnauthorized();
    }

    public function test_invalid_non_video_upload_is_rejected(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();

        $this->actingAs($user)->post('/video-analysis', [
            'video' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_http_driver_sends_the_video_and_normalizes_the_api_response(): void
    {
        Storage::fake('local');

        config([
            'services.video_ai.driver' => 'http',
            'services.video_ai.endpoint' => 'https://video-ai.test/analyze',
            'services.video_ai.api_key' => 'test-key',
        ]);

        Http::fake([
            'video-ai.test/*' => Http::response([
                'transcript' => 'Example transcript from a real video API.',
                'summary' => 'A quick summary.',
                'titles' => ['First title', 'Second title'],
                'keywords' => ['street food', 'davao city'],
                'hashtags' => ['#StreetFood', '#Davao'],
                'description' => 'Suggested description.',
                'confidence' => 0.87,
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/video-analysis', [
            'video' => UploadedFile::fake()->create('clip.mp4', 1024, 'video/mp4'),
            'title' => 'Street food tour',
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('analysis.keywords', ['street food', 'davao city'])
            ->assertJsonPath('analysis.tags', ['#StreetFood', '#Davao'])
            ->assertJsonPath('analysis.title_suggestions', ['First title', 'Second title'])
            ->assertJsonPath('analysis.confidence', 87);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://video-ai.test/analyze'
                && $request->hasFile('video', null, 'clip.mp4')
                && $request->hasHeader('Authorization', 'Bearer test-key');
        });
    }

    public function test_transcript_only_api_response_is_enriched_with_local_heuristics(): void
    {
        Storage::fake('local');

        config([
            'services.video_ai.driver' => 'http',
            'services.video_ai.endpoint' => 'https://video-ai.test/analyze',
        ]);

        Http::fake([
            'video-ai.test/*' => Http::response([
                'transcript' => 'Today we walk through the best street food stalls in Davao City. We taste grilled seafood, local desserts, and fresh fruit shakes.',
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/video-analysis', [
            'video' => UploadedFile::fake()->create('street-food.mp4', 1024, 'video/mp4'),
            'title' => 'Davao Street Food Tour',
            'category' => 'Food & Cooking',
        ], ['Accept' => 'application/json']);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('analysis.metadata.heuristic_enrichment', true);

        $this->assertNotEmpty($response->json('analysis.keywords'));
        $this->assertNotEmpty($response->json('analysis.tags'));
        $this->assertNotEmpty($response->json('analysis.title_suggestions'));
        $this->assertNotNull($response->json('analysis.description'));
    }
}
