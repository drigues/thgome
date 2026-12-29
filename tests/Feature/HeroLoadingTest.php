<?php

use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Support\TitleLines;

function heroOf(string $html): string
{
    preg_match('/<section[^>]*data-hero>.*?<\/section>/s', $html, $match);

    return $match[0] ?? '';
}

it('renders the hero title already split, so the animation does not wait for JavaScript', function () {
    $hero = heroOf($this->get('/')->assertSuccessful()->getContent());

    expect($hero)
        ->toContain('<span class="sr-only">Software Designer. Product Engineer.</span>')
        ->toContain('<span class="char split-char" style="--char-index:0">S</span>')
        ->not->toContain('data-split');

    expect(substr_count($hero, 'split-char'))->toBe(mb_strlen('SoftwareDesigner.ProductEngineer.'));
});

it('never hides hero content behind a class only JavaScript removes', function () {
    $html = $this->get('/')->getContent();

    expect(heroOf($html))->not->toContain('opacity-0')
        ->and($html)->not->toContain('Splitting(')
        ->and($html)->not->toContain("gsap.to('[data-hero");
});

it('loads the fonts from the head instead of an import inside the stylesheet', function () {
    $this->get('/')->assertSee('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne', false);

    expect(file_get_contents(resource_path('css/app.css')))->not->toContain('@import url');
});

it('escapes the hero title typed in the admin', function () {
    Setting::set('hero_title', '<b>A & B</b>');

    expect(heroOf($this->get('/')->getContent()))->not->toContain('<b>')->toContain('A &amp; B');
});

it('keeps one word per line on mobile, so the title height survives the font swap', function () {
    expect(substr_count(heroOf($this->get('/')->getContent()), 'class="block sm:inline-block whitespace-nowrap"'))->toBe(4);
});

it('animates every page title without waiting for JavaScript', function (string $path, string $title) {
    Project::create(['title' => 'Navego Óbidos', 'slug' => 'navego-obidos', 'is_active' => true]);
    Post::create(['title' => 'Designing & trust', 'is_published' => true, 'published_at' => now()]);

    $html = $this->get($path)->assertSuccessful()->getContent();

    expect($html)
        ->toContain('<span class="sr-only">'.$title.'</span>')
        ->toContain('split-char')
        ->not->toContain('data-split')
        ->not->toContain('Splitting')
        ->not->toContain("gsap.utils.toArray('[data-animate]')");
    expect(substr_count($html, '<h1'))->toBe(1);
})->with([
    'about' => ['/about', 'Designer. Builder. Systems thinker.'],
    'work' => ['/work', 'Work'],
    'blog' => ['/blog', 'Blog'],
    'contact' => ['/contact', 'Let&#039;s build something.'],
    'project' => ['/work/navego-obidos', 'Navego Óbidos'],
    'post' => ['/blog/designing-trust', 'Designing &amp; trust'],
]);

it('turns a title with line breaks into plain text lines', function () {
    expect(TitleLines::fromHtml('Designer &amp; <b>Builder</b>.<br/>Systems<BR>'))->toBe(['Designer & Builder.', 'Systems']);
});

it('keeps closed Alpine blocks hidden while JavaScript loads', function () {
    $contact = $this->get('/contact')->getContent();

    expect(file_get_contents(resource_path('css/app.css')))->toContain('[x-cloak] { display: none !important; }')
        ->and(file_get_contents(resource_path('views/components/project-lightbox.blade.php')))->toContain('x-show="isOpen" x-cloak')
        ->and($contact)->toContain('x-show="success" x-cloak')
        ->toContain('x-show="error" x-cloak')
        ->toContain('x-show="loading" x-cloak')
        ->toContain('x-show="errors.name" x-cloak');
});
