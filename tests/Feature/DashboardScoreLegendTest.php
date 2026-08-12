<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardScoreLegendTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_keyword_relevance_score_label(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('KS = Keyword Relevance Score');
    }
}
