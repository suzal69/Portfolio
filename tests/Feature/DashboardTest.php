<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }

    public function test_public_page_views_are_recorded(): void
    {
        $this->get('/')->assertOk();

        $this->assertDatabaseCount('page_views', 1);
        $this->assertDatabaseHas('page_views', ['path' => '/']);
    }
}
