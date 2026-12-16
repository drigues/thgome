<?php

use App\Models\Setting;

it('shows the privacy policy', function () {
    Setting::set('contact_email', 'hello@example.com');

    $this->get('/privacy')
        ->assertSuccessful()
        ->assertSee('Google Analytics')
        ->assertSee('consent')
        ->assertSee('14 months')
        ->assertSee('_ga')
        ->assertSee('thgo_consent')
        ->assertSee('hello@example.com');
});

it('lists the privacy policy in the sitemap', function () {
    $this->get('/sitemap.xml')
        ->assertSuccessful()
        ->assertSee('<loc>'.url('/privacy').'</loc>', false);
});
