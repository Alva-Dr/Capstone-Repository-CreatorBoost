<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UploadVideoTabTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_includes_upload_video_tab_content(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Upload Video');
        $response->assertSee('Upload a video to prep it for SEO analysis');
        $response->assertSee('Video Title');
        $response->assertSee('Transfer to Upload');
        $response->assertSee('AI video reading');
        $response->assertSee('Analyze video');
    }
}
