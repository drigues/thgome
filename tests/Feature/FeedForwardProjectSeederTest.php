<?php

use App\Models\Category;
use App\Models\Project;
use Database\Seeders\FeedForwardProjectSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Category::query()->create(['name' => 'Design Systems', 'slug' => 'design-systems']);
});

it('creates the FeedForward case with a short title and one 2K and two Avios images as resources', function () {
    $this->seed(FeedForwardProjectSeeder::class);

    $project = Project::query()->where('slug', 'feedforward-google-meet')->sole();

    expect($project)
        ->title->toBe('FeedForward')
        ->client->toBe('Mindera')
        ->category->name->toBe('Design Systems');

    expect($project->description_two)
        ->not->toContain("What's next")
        ->not->toContain('github.io')
        ->toContain('<h2>Other work at Mindera</h2><h3>2K Games')
        ->toContain('<h3>Avios: goals')
        ->toContain('<a href="/prototypes/mafia-landing/">live prototype</a>');

    expect($project->getMedia('cover')->pluck('file_name')->all())->toBe(['feedforward-01-cover.webp'])
        ->and($project->getMedia('image_block')->pluck('file_name')->all())->toBe([
            'feedforward-02-flow.webp',
            'feedforward-03-scale.webp',
            'feedforward-04-light-dark.webp',
            'feedforward-05-design-system.webp',
        ])
        ->and($project->getMedia('gallery')->pluck('file_name')->all())->toBe([
            '2k-01-skins.webp',
            'avios-02-find-a-reward.webp',
            'avios-03-goal-set.webp',
        ]);
});

it('updates the case instead of duplicating it or its images, and keeps the source files', function () {
    $this->seed(FeedForwardProjectSeeder::class);
    $this->seed(FeedForwardProjectSeeder::class);

    $project = Project::query()->where('slug', 'feedforward-google-meet')->sole();

    expect(Project::query()->where('slug', 'feedforward-google-meet')->count())->toBe(1)
        ->and($project->getMedia('gallery'))->toHaveCount(3)
        ->and($project->getMedia('image_block'))->toHaveCount(4)
        ->and(database_path('seeders/media/feedforward/avios-03-goal-set.webp'))->toBeFile();
});

it('ships the Mafia II prototype from thgo.me itself', function () {
    expect(public_path('prototypes/mafia-landing/index.html'))->toBeFile()
        ->and(public_path('prototypes/mafia-landing/assets/hero.jpg'))->toBeFile()
        ->and(file_get_contents(public_path('prototypes/mafia-landing/index.html')))->toContain('noindex');
});
