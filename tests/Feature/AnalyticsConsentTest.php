<?php

use App\Models\Setting;

beforeEach(function () {
    Setting::set('google_analytics_id', 'G-811R0MD3EX');
});

it('does not load Google Analytics before the visitor chooses', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertDontSee('googletagmanager.com/gtag/js', false)
        ->assertSee('id="cookie-banner"', false);
});

it('loads Google Analytics when the visitor has accepted', function () {
    $this->withUnencryptedCookie('thgo_consent', 'granted')
        ->get('/')
        ->assertSuccessful()
        ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-811R0MD3EX', false);
});

it('does not load Google Analytics when the consent cookie holds anything other than granted', function (string $value) {
    $this->withUnencryptedCookie('thgo_consent', $value)
        ->get('/about')
        ->assertSuccessful()
        ->assertDontSee('googletagmanager.com/gtag/js', false);
})->with(['denied', 'GRANTED', 'granted;', 'yes']);

it('passes the measurement id to the consent script without loading it', function () {
    $this->get('/about')
        ->assertSuccessful()
        ->assertSee('<meta name="ga-measurement-id" content="G-811R0MD3EX">', false);
});

it('ignores a measurement id that is not a GA4 id', function () {
    Setting::set('google_analytics_id', "G-1');alert(1)//");

    $this->withUnencryptedCookie('thgo_consent', 'granted')
        ->get('/about')
        ->assertSuccessful()
        ->assertDontSee('googletagmanager.com/gtag/js', false)
        ->assertDontSee('ga-measurement-id', false)
        ->assertDontSee('id="cookie-banner"', false);
});

it('shows no banner and no analytics when no measurement id is set', function () {
    Setting::set('google_analytics_id', null);

    $this->withUnencryptedCookie('thgo_consent', 'granted')
        ->get('/')
        ->assertSuccessful()
        ->assertDontSee('googletagmanager.com/gtag/js', false)
        ->assertDontSee('id="cookie-banner"', false)
        ->assertDontSee('data-consent-open', false);
});

it('gives accept and decline the same weight', function () {
    $html = $this->get('/')->assertSuccessful()->getContent();

    preg_match('/<button[^>]*class="([^"]*)"[^>]*data-consent="granted"/', $html, $accept);
    preg_match('/<button[^>]*class="([^"]*)"[^>]*data-consent="denied"/', $html, $decline);

    expect($accept[1] ?? null)->not->toBeNull()
        ->and($decline[1] ?? null)->toBe($accept[1]);
});

it('lets the visitor change the choice and read the policy from the footer', function () {
    $this->get('/work')
        ->assertSuccessful()
        ->assertSee('data-consent-open', false)
        ->assertSee('Cookie settings')
        ->assertSee('href="'.route('privacy').'"', false);
});
