<?php

use App\Models\Project;
use App\Models\Setting;

beforeEach(function () {
    Setting::set('site_name', 'Thiago Rodrigues');
    Setting::set('social_linkedin', 'https://www.linkedin.com/in/thgorodrigues/');
    Setting::set('social_github', 'https://github.com/drigues');
    Setting::set('social_instagram', null);
});

/**
 * @return list<array<string, mixed>>
 */
function structuredDataOf(string $html): array
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $blocks);

    return collect($blocks[1])
        ->flatMap(function (string $json): array {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

            return $data['@graph'] ?? [$data];
        })
        ->values()
        ->all();
}

/**
 * @param  list<array<string, mixed>>  $items
 * @return array<string, mixed>|null
 */
function structuredItemOfType(array $items, string $type): ?array
{
    return collect($items)->firstWhere('@type', $type);
}

it('describes the person and the website on the home page', function () {
    $html = $this->get('/')->assertSuccessful()->getContent();
    $items = structuredDataOf($html);

    $person = structuredItemOfType($items, 'Person');
    $website = structuredItemOfType($items, 'WebSite');

    expect($html)->toContain('"@context":"https:\/\/schema.org"')
        ->and($person)->not->toBeNull()
        ->and($person['name'])->toBe('Thiago Rodrigues')
        ->and($person['jobTitle'])->toBe('Software Designer, Product Engineer')
        ->and($person['url'])->toBe(url('/'))
        ->and($person['sameAs'])->toBe([
            'https://www.linkedin.com/in/thgorodrigues/',
            'https://github.com/drigues',
        ])
        ->and($website)->not->toBeNull()
        ->and($website['url'])->toBe(url('/'));
});

it('describes each case study as a creative work', function () {
    $project = Project::create(['title' => 'Navego Óbidos', 'excerpt' => 'Tourism app', 'is_active' => true]);

    $work = structuredItemOfType(structuredDataOf($this->get(route('project', $project))->getContent()), 'CreativeWork');

    expect($work)->not->toBeNull()
        ->and($work['name'])->toBe('Navego Óbidos')
        ->and($work['url'])->toBe(route('project', $project))
        ->and($work['author']['name'])->toBe('Thiago Rodrigues');
});

it('keeps a project title from breaking out of the script tag', function () {
    $project = Project::create(['title' => 'Evil </script><script>alert(1)</script>', 'is_active' => true]);

    $html = $this->get(route('project', $project))->assertSuccessful()->getContent();

    expect($html)->not->toContain('<script>alert(1)')
        ->and(structuredItemOfType(structuredDataOf($html), 'CreativeWork')['name'])
        ->toBe('Evil </script><script>alert(1)</script>');
});

it('never leaks raw PHP into the page', function (string $path) {
    expect($this->get($path)->assertSuccessful()->getContent())->not->toContain('<?php');
})->with(['/', '/work', '/about', '/privacy']);
