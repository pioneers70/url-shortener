<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_short_code_returns_404(): void
    {
        $response = $this->get('/does-not-exist');

        $response->assertNotFound();
    }

    public function test_valid_short_code_redirects_and_logs_a_click(): void
    {
        $user = User::factory()->create();
        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/page',
        ]);

        $response = $this->get('/' . $link->short_code, [
            'REMOTE_ADDR' => '203.0.113.5',
        ]);

        $response->assertRedirect('https://example.com/page');
        $this->assertDatabaseHas('clicks', [
            'link_id' => $link->id,
            'ip_address' => '203.0.113.5',
        ]);
    }
}
