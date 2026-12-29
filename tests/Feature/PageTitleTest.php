<?php

use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;

beforeEach(function () {
    Setting::set('site_name', 'Thiago Rodrigues');
    Setting::set('seo_title_suffix', '— Thiago Rodrigues · Product Designer');
});

function pageTitleOf(string $html): string
{
    preg_match('/<title>(.*?)<\/title>/s', $html, $match);

    return html_entity_decode(trim((string) preg_replace('/\s+/', ' ', $match[1] ?? '')));
}

it('uses the name and role alone on the home page', function () {
    expect(pageTitleOf($this->get('/')->getContent()))
        ->toBe('Thiago Rodrigues — Software Designer, Product Engineer');
});

it('puts the page name before the name and role on inner pages', function (string $path, string $title) {
    expect(pageTitleOf($this->get($path)->assertSuccessful()->getContent()))
        ->toBe($title);
})->with([
    ['/work', 'Work · Thiago Rodrigues — Software Designer, Product Engineer'],
    ['/about', 'About · Thiago Rodrigues — Software Designer, Product Engineer'],
    ['/contact', 'Contact · Thiago Rodrigues — Software Designer, Product Engineer'],
    ['/privacy', 'Privacy · Thiago Rodrigues — Software Designer, Product Engineer'],
]);

it('names the project in the title of each case study', function () {
    $project = Project::create(['title' => 'Navego Óbidos', 'is_active' => true, 'meta_title' => 'Tourism app']);

    expect(pageTitleOf($this->get(route('project', $project))->assertSuccessful()->getContent()))
        ->toBe('Navego Óbidos · Thiago Rodrigues — Software Designer, Product Engineer');
});

it('keeps every sitemap title unique and never repeats the name', function () {
    Project::create(['title' => 'Navego Óbidos', 'is_active' => true]);
    Project::create(['title' => 'Mesahu', 'is_active' => true]);
    Post::create(['title' => 'Designing for trust', 'is_published' => true, 'published_at' => now()]);

    preg_match_all('/<loc>(.*?)<\/loc>/', $this->get('/sitemap.xml')->getContent(), $locations);

    $titles = collect($locations[1])->mapWithKeys(fn (string $url): array => [
        $url => pageTitleOf($this->get((string) parse_url($url, PHP_URL_PATH))->assertSuccessful()->getContent()),
    ]);

    expect($titles)->toHaveCount(count($locations[1]))
        ->and($titles->unique()->count())->toBe($titles->count());

    $titles->each(fn (string $title) => expect(substr_count($title, 'Thiago Rodrigues'))->toBe(1));
});
