<?php

use App\Filament\Resources\ProjectResource\Pages\CreateProject;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

it('shows both store badges linking to the stores when the project has them', function () {
    $project = Project::factory()->withStoreLinks()->create();

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertSee('href="https://apps.apple.com/app/id1234567890"', false)
        ->assertSee('href="https://play.google.com/store/apps/details?id=pt.navego.obidos"', false)
        ->assertSee('Download on the App Store')
        ->assertSee('Get it on Google Play');
});

it('places the get the app label before the two store badges', function () {
    $project = Project::factory()->withStoreLinks()->create();

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertSeeInOrder(['Get the app', 'Download on the App Store', 'Get it on Google Play']);
});

it('shows the store badges on a white background', function () {
    $project = Project::factory()->withStoreLinks()->create();

    $html = $this->get(route('project', $project))->getContent();

    expect($html)->toMatch('/href="https:\/\/apps\.apple\.com\/app\/id1234567890"[^>]*class="[^"]*bg-white[^"]*"/');
});

it('shows only the store badge that is filled in', function () {
    $project = Project::factory()->create([
        'google_play_url' => 'https://play.google.com/store/apps/details?id=pt.navego.obidos',
    ]);

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertSee('Get it on Google Play')
        ->assertDontSee('Download on the App Store');
});

it('shows no store badges when the project has no store links', function () {
    $project = Project::factory()->create();

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertDontSee('Download on the App Store')
        ->assertDontSee('Get it on Google Play');
});

it('keeps the website link next to the store badges', function () {
    $project = Project::factory()->withStoreLinks()->create(['url' => 'https://obidos.navego.pt']);

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertSee('href="https://obidos.navego.pt"', false)
        ->assertSee('Get it on Google Play');
});

it('opens store links in a new tab without leaking the opener', function () {
    $project = Project::factory()->withStoreLinks()->create();

    $html = $this->get(route('project', $project))->getContent();

    expect($html)->toMatch('/href="https:\/\/apps\.apple\.com\/app\/id1234567890"[^>]*target="_blank"[^>]*rel="noopener noreferrer"/');
});

it('stores the store links as mass-assignable fields', function () {
    $project = Project::factory()->create([
        'app_store_url' => 'https://apps.apple.com/app/id1',
        'google_play_url' => 'https://play.google.com/store/apps/details?id=x',
    ]);

    expect($project->fresh())
        ->app_store_url->toBe('https://apps.apple.com/app/id1')
        ->google_play_url->toBe('https://play.google.com/store/apps/details?id=x');
});

it('rejects store links that do not point to the official stores', function (string $field, string $url) {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => 'Óbidos, Village Guide',
            'slug' => 'obidos-village-guide',
            $field => $url,
        ])
        ->call('create')
        ->assertHasFormErrors([$field => 'regex']);
})->with([
    'app store on another domain' => ['app_store_url', 'https://evil.example.com/app'],
    'google play on another domain' => ['google_play_url', 'https://evil.example.com/details?id=x'],
]);

it('saves official store links from the admin form', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => 'Óbidos, Village Guide',
            'slug' => 'obidos-village-guide',
            'video_embeds' => [],
            'app_store_url' => 'https://apps.apple.com/app/id1234567890',
            'google_play_url' => 'https://play.google.com/store/apps/details?id=pt.navego.obidos',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Project::query()->where('slug', 'obidos-village-guide')->first())
        ->google_play_url->toBe('https://play.google.com/store/apps/details?id=pt.navego.obidos');
});
