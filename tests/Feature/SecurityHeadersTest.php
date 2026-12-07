<?php

it('sends HSTS on secure requests', function () {
    $this->get('https://thgo.me/about')
        ->assertSuccessful()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
});

it('does not send HSTS on plain http requests', function () {
    $this->get('http://thgo.me/about')
        ->assertSuccessful()
        ->assertHeaderMissing('Strict-Transport-Security');
});

it('sends a content security policy on public pages', function () {
    $policy = $this->get('https://thgo.me/about')
        ->assertSuccessful()
        ->headers->get('Content-Security-Policy');

    expect($policy)
        ->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("frame-ancestors 'self'")
        ->toContain("base-uri 'self'")
        ->toContain("form-action 'self'")
        ->toContain('https://www.googletagmanager.com')
        ->toContain('https://fonts.googleapis.com')
        ->toContain('https://fonts.gstatic.com')
        ->toContain('https://www.youtube.com')
        ->toContain('https://player.vimeo.com');
});

it('leaves the admin panel without a content security policy', function () {
    $this->get('https://thgo.me/admin/login')
        ->assertSuccessful()
        ->assertHeaderMissing('Content-Security-Policy');
});

it('asks crawlers not to index the Forge preview domain', function () {
    $this->get('https://thgome.on-forge.com/about')
        ->assertSuccessful()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('lets crawlers index the primary domain', function () {
    $this->get('https://thgo.me/about')
        ->assertSuccessful()
        ->assertHeaderMissing('X-Robots-Tag');
});
