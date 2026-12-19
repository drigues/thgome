<?php

use App\Models\Category;
use App\Models\Project;
use Database\Seeders\ObidosProjectSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Category::query()->create(['name' => '0→1 Products', 'slug' => '0-1-products']);
});

it('creates the Óbidos case with the new copy and the Figma exports', function () {
    $this->seed(ObidosProjectSeeder::class);

    $project = Project::query()->where('slug', 'obidos-village-guide')->sole();

    expect($project)
        ->title->toBe('Óbidos Guide')
        ->excerpt->toStartWith('Óbidos Village Guide is')
        ->app_store_url->toBe('https://apps.apple.com/app/id6842543941')
        ->google_play_url->toBe('https://play.google.com/store/apps/details?id=pt.navego.obidos')
        ->category->name->toBe('0→1 Products');

    expect($project->description_two)->not->toContain("What's next");

    expect($project->getMedia('cover'))->toHaveCount(1)
        ->and($project->getMedia('thumbnail')->pluck('file_name')->all())->toBe(['01-cover.webp'])
        ->and($project->getMedia('image_block')->pluck('file_name')->all())->toBe([
            '03-design-system.webp',
            '04-narrators.webp',
            '05-core-flow.webp',
            '06-one-codebase.webp',
        ]);
});

it('updates the case instead of duplicating it or its images, and keeps the source files', function () {
    $this->seed(ObidosProjectSeeder::class);
    $this->seed(ObidosProjectSeeder::class);

    $project = Project::query()->where('slug', 'obidos-village-guide')->sole();

    expect(Project::query()->where('slug', 'obidos-village-guide')->count())->toBe(1)
        ->and($project->getMedia('image_block'))->toHaveCount(4)
        ->and($project->getMedia('cover'))->toHaveCount(1)
        ->and(database_path('seeders/media/obidos/cover.webp'))->toBeFile();
});
