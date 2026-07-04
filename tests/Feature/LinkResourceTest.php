<?php

namespace Tests\Feature;

use App\Filament\Resources\Links\LinkResource;
use App\Filament\Resources\Links\Pages\ListLinks;
use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LinkResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_only_sees_their_own_links_in_the_cabinet(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownLink = Link::create([
            'user_id' => $owner->id,
            'original_url' => 'https://example.com/mine',
        ]);
        $otherLink = Link::create([
            'user_id' => $otherUser->id,
            'original_url' => 'https://example.com/not-mine',
        ]);

        $this->actingAs($owner);

        Livewire::test(ListLinks::class)
            ->assertCanSeeTableRecords([$ownLink])
            ->assertCanNotSeeTableRecords([$otherLink]);
    }

    public function test_creating_a_link_via_the_resource_assigns_the_current_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(\App\Filament\Resources\Links\Pages\CreateLink::class)
            ->fillForm([
                'original_url' => 'https://example.com/created-in-cabinet',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('links', [
            'user_id' => $user->id,
            'original_url' => 'https://example.com/created-in-cabinet',
        ]);
    }

    public function test_user_gets_404_viewing_another_users_link_directly(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $otherLink = Link::create([
            'user_id' => $otherUser->id,
            'original_url' => 'https://example.com/not-mine',
        ]);

        $this->actingAs($owner);

        $response = $this->get(LinkResource::getUrl('view', ['record' => $otherLink]));

        $response->assertNotFound();
    }

    public function test_creating_a_link_rejects_a_schemeless_url(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(\App\Filament\Resources\Links\Pages\CreateLink::class)
            ->fillForm([
                'original_url' => 'example.com/no-scheme',
            ])
            ->call('create')
            ->assertHasFormErrors(['original_url']);

        $this->assertDatabaseMissing('links', [
            'original_url' => 'example.com/no-scheme',
        ]);
    }
}
