<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_platform_console_instead_of_creator_tools(): void
    {
        $admin = User::factory()->create(['is_super_admin' => true]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Platform operations center');
        $response->assertSee('Accounts Monitor');
        $response->assertSee('Paid subscriber directory');
        $response->assertSee('API Connections');
        $response->assertSee('Recent registrations');
        $response->assertDontSee('Upload a video to prep it for SEO analysis');
        $response->assertDontSee('KS = Keyword Relevance Score');
        $response->assertDontSee('AI video reading');
    }

    public function test_creator_does_not_see_the_admin_console(): void
    {
        $creator = User::factory()->create(['is_super_admin' => false]);

        $response = $this->actingAs($creator)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Upload a video to prep it for SEO analysis');
        $response->assertSee('KS = Keyword Relevance Score');
        $response->assertDontSee('Platform operations center');
        $response->assertDontSee('Paid subscriber directory');
    }

    public function test_demo_admin_login_creates_and_authenticates_an_admin(): void
    {
        $response = $this->post('/demo-login/admin');

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $admin = User::where('email', 'admin@creatorboost.test')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_super_admin);
    }
}
