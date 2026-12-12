<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_guest_can_view_the_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Continue as demo creator');
        $response->assertSee('Continue as demo admin');
    }
}
