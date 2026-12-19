<?php

use App\Filament\Resources\ProjectResource\Pages\CreateProject;
use App\Models\Project;
use App\Models\User;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\MediaLibrary\Conversions\ConversionCollection;

beforeEach(function () {
    Storage::fake('public');
});

function projectWithCover(int $width = 2880, int $height = 1620): Project
{
    $project = Project::factory()->create();

    $project->addMedia(UploadedFile::fake()->image('cover.png', $width, $height))
        ->toMediaCollection('cover', 'public');

    return $project->fresh();
}

it('keeps the uploaded cover sharp enough for retina screens without cropping or upscaling it', function () {
    $this->actingAs(User::factory()->create());

    $coverField = collect(Livewire::test(CreateProject::class)->instance()->form->getFlatComponents())
        ->first(fn ($component) => $component instanceof SpatieMediaLibraryFileUpload && $component->getCollection() === 'cover');

    expect($coverField)
        ->getImageResizeMode()->toBe('contain')
        ->getImageResizeTargetWidth()->toBe('2880')
        ->getImageResizeTargetHeight()->toBe('1620')
        ->getImageResizeUpscale()->toBeFalse();
});

it('generates a retina and a medium webp version of the cover', function () {
    $media = projectWithCover()->getFirstMedia('cover');

    expect($media->hasGeneratedConversion('hero'))->toBeTrue()
        ->and($media->hasGeneratedConversion('hero-md'))->toBeTrue()
        ->and($media->getUrl('hero'))->toEndWith('.webp')
        ->and($media->getUrl('hero-md'))->toEndWith('.webp');

    expect(getimagesize($media->getPath('hero'))[0])->toBe(2880)
        ->and(getimagesize($media->getPath('hero-md'))[0])->toBe(1440);
});

it('encodes both cover sizes once at high quality, without lossy responsive copies, so text and gradients stay sharp', function () {
    $media = projectWithCover()->getFirstMedia('cover');

    $conversions = ConversionCollection::createForMedia($media);

    foreach (['hero', 'hero-md'] as $name) {
        $conversion = $conversions->getByName($name);

        expect($conversion->getManipulations()->getFirstManipulationArgument('quality'))->toBe(95)
            ->and($conversion->shouldGenerateResponsiveImages())->toBeFalse();
    }
});

it('never upscales a small cover in the hero version', function () {
    $media = projectWithCover(1200, 800)->getFirstMedia('cover');

    [$width] = getimagesize($media->getPath('hero'));

    expect($width)->toBe(1200);
});

it('serves the hero cover with a srcset so each screen gets the right size', function () {
    $project = projectWithCover();
    $media = $project->getFirstMedia('cover');

    $html = $this->get(route('project', $project))->assertSuccessful()->getContent();

    expect($html)
        ->toContain('src="'.$media->getUrl('hero').'"')
        ->toContain('srcset="'.$media->getUrl('hero-md').' 1440w, '.$media->getUrl('hero').' 2880w"')
        ->toContain('sizes="100vw"');
});

it('falls back to the original cover while the hero version is missing', function () {
    $project = projectWithCover();
    $project->getFirstMedia('cover')->markAsConversionNotGenerated('hero')->save();
    $media = $project->fresh()->getFirstMedia('cover');

    $this->get(route('project', $project))
        ->assertSuccessful()
        ->assertSee('src="'.$media->getUrl().'"', false)
        ->assertDontSee('srcset=', false);
});
