<?php

use App\Models\Setting;

function heroOf(string $html): string
{
    preg_match('/<section[^>]*data-hero>.*?<\/section>/s', $html, $match);

    return $match[0] ?? '';
}

it('renders the hero title already split, so the animation does not wait for JavaScript', function () {
    $hero = heroOf($this->get('/')->assertSuccessful()->getContent());

    expect($hero)
        ->toContain('<span class="sr-only">Software Designer. Product Engineer.</span>')
        ->toContain('<span class="char hero-char" style="--char-index:0">S</span>')
        ->not->toContain('data-split');

    expect(substr_count($hero, 'hero-char'))->toBe(mb_strlen('SoftwareDesigner.ProductEngineer.'));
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
