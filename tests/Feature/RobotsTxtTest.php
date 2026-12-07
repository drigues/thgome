<?php

it('points crawlers to the production sitemap', function () {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)
        ->toContain('Sitemap: https://thgo.me/sitemap.xml')
        ->not->toContain('localhost')
        ->toContain('Disallow: /admin');
});
