<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_encode_base62_is_deterministic_and_alphanumeric(): void
    {
        $this->assertSame('1', Link::encodeBase62(1));
        $this->assertSame('10', Link::encodeBase62(62));
        $this->assertMatchesRegularExpression('/^[0-9a-zA-Z]+$/', Link::encodeBase62(123456));
    }

    public function test_creating_a_link_assigns_a_unique_short_code(): void
    {
        $user = User::factory()->create();

        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/page',
        ]);

        $this->assertNotNull($link->short_code);
        $this->assertSame(Link::encodeBase62($link->id), $link->short_code);
    }

    public function test_short_url_accessor_combines_app_url_and_short_code(): void
    {
        $user = User::factory()->create();

        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/page',
        ]);

        $this->assertSame(
            rtrim(config('app.url'), '/') . '/' . $link->short_code,
            $link->short_url
        );
    }

    public function test_deleting_a_link_cascades_to_its_clicks(): void
    {
        $user = User::factory()->create();
        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/page',
        ]);
        $click = $link->clicks()->create(['ip_address' => '203.0.113.9']);

        $link->delete();

        $this->assertDatabaseMissing('clicks', ['id' => $click->id]);
    }
}
