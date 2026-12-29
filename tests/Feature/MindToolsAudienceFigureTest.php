<?php

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function mindToolsFigureMigration(): object
{
    return require database_path('migrations/2026_12_29_180000_correct_mindtools_audience_figure_in_projects.php');
}

function mindToolsProject(string $slug = 'mindtools'): Project
{
    return Project::withoutEvents(fn (): Project => Project::query()->create([
        'title' => 'MindTools',
        'slug' => $slug,
        'excerpt' => 'Interface design for a 24M-user learning platform — covering a website redesign.',
        'description' => '<p>A platform serving <strong>24 million professionals annually</strong> with articles.</p>',
        'is_active' => true,
    ]));
}

it('says 2M+ on the MindTools case, as on the CV', function () {
    $project = mindToolsProject();

    mindToolsFigureMigration()->up();

    expect($project->refresh()->excerpt)->toBe('Interface design for a 2M+ user learning platform — covering a website redesign.')
        ->and($project->description)->toBe('<p>A platform serving <strong>2 million+ professionals annually</strong> with articles.</p>');
});

it('leaves other projects alone', function () {
    $project = mindToolsProject('another-case');

    mindToolsFigureMigration()->up();

    expect($project->refresh()->excerpt)->toContain('24M-user');
});

it('restores the previous wording on rollback', function () {
    $project = mindToolsProject();
    $original = $project->only(['excerpt', 'description']);

    mindToolsFigureMigration()->up();
    mindToolsFigureMigration()->down();

    expect($project->refresh()->only(['excerpt', 'description']))->toBe($original);
});
