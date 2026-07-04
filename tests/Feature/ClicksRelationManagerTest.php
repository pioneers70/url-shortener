<?php

namespace Tests\Feature;

use App\Filament\Resources\Links\RelationManagers\ClicksRelationManager;
use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClicksRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_clicks_for_the_link(): void
    {
        $user = User::factory()->create();
        $link = Link::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/page',
        ]);
        $click = $link->clicks()->create(['ip_address' => '198.51.100.7']);

        $this->actingAs($user);

        Livewire::test(ClicksRelationManager::class, [
            'ownerRecord' => $link,
            'pageClass' => \App\Filament\Resources\Links\Pages\ViewLink::class,
        ])->assertCanSeeTableRecords([$click]);
    }
}
