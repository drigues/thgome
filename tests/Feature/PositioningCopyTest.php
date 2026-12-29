<?php

use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;

afterEach(function () {
    Carbon::setTestNow();
});

it('presents Thiago as a Product Engineer across the main pages', function (string $path) {
    $this->get($path)
        ->assertSuccessful()
        ->assertSee('Product Engineer');
})->with([
    'home' => '/',
    'about' => '/about',
    'contact' => '/contact',
]);

it('no longer calls Thiago a Product Designer on the home and contact pages', function (string $path) {
    $this->get($path)->assertDontSee('Product Designer');
})->with([
    'home' => '/',
    'contact' => '/contact',
]);

it('stores the Product Engineer positioning in the site settings', function () {
    expect(Setting::get('hero_title'))->toBe('Software Designer.')
        ->and(Setting::get('hero_secondary_title'))->toBe('Product Engineer.')
        ->and(Setting::get('hero_subtitle'))->toEndWith('from the first sketch to live.')
        ->and(Setting::get('seo_title_suffix'))->toBe('— Software Designer, Product Engineer')
        ->and(Setting::get('site_tagline'))->toBe('Software Designer, Product Engineer · Design + Code')
        ->and(Setting::get('about_title'))->toBe('Designer. Builder.<br>Systems thinker.')
        ->and(Setting::get('about_text'))->toContain('a Software Designer and Product Engineer');
});

it('introduces Thiago Rodrigues in the about text setting', function () {
    expect(Setting::get('about_text'))->toContain('Thiago Rodrigues')
        ->not->toContain('Oliveira');
});

it('never mentions the discarded Oliveira surname on public pages', function (string $path) {
    $html = $this->get($path)->assertSuccessful()->getContent();

    expect(mb_strtolower($html))->not->toContain('oliveira');
})->with([
    'home' => '/',
    'about' => '/about',
    'contact' => '/contact',
    'cv' => '/cv',
    'work' => '/work',
]);

it('signs the pages as Thiago Rodrigues', function (string $path) {
    $this->get($path)->assertSee('Thiago Rodrigues');
})->with([
    'home' => '/',
    'about' => '/about',
    'contact' => '/contact',
    'cv' => '/cv',
    'work' => '/work',
]);

it('gives Software Designer and Product Engineer the same weight in the hero', function () {
    $this->get('/')
        ->assertSee('<h1 class="page-title', false)
        ->assertSeeInOrder(['Software Designer.', 'Product Engineer.', 'from the first sketch to live.'])
        ->assertSeeInOrder(['10+ yrs experience in product', '5+ industries', 'UK, USA, PT, BR projects']);
});

it('lists Software Designer and Product Engineer in the marquee', function () {
    $this->get('/')->assertSee('data-marquee', false)->assertSeeInOrder(['data-marquee', 'Software Designer', 'Product Engineer'], false);
});

it('restores the original about snippet on the home page', function () {
    $this->get('/')
        ->assertSee('Cases that')
        ->assertSee('moved the needle')
        ->assertSee('Designer. Builder.<br>Systems thinker.', false)
        ->assertSee('I work to find the balance between user needs and business goals — where every design decision truly matters.')
        ->assertSee("I'm Thiago Rodrigues, a Software Designer and Product Engineer. I help teams find the real problem", false)
        ->assertDontSee('understanding the real problem')
        ->assertDontSee('research, interface, front end, back end')
        ->assertDontSee('I used to hand my designs over')
        ->assertDontSee('Built, shipped,');
});

it('drops the handoffs stat from the home page', function () {
    $this->get('/')
        ->assertDontSee('handoffs</p>', false)
        ->assertSeeInOrder(['10+', 'yrs experience', '5+', 'industries', '3', 'live products', '2×', 'Google Award']);
});

it('closes every page with the product engineer line in the footer', function () {
    $this->get('/')
        ->assertSee('Designing and shipping products that matter.')
        ->assertDontSee('Laravel, Tailwind, Forge');
});

it('draws a line icon for each known service', function (string $slug) {
    $this->blade('<x-service-icon :slug="$slug" glyph="◆" />', ['slug' => $slug])
        ->assertSee('<svg', false)
        ->assertSee('stroke="currentColor"', false)
        ->assertDontSee('◆');
})->with([
    'zero-to-one-product-build',
    'product-design',
    'design-systems',
    'ux-research',
    'ai-augmented-design',
    'technical-product-consulting',
]);

it('falls back to the stored glyph for an unknown service', function () {
    $this->blade('<x-service-icon slug="something-new" glyph="◎" />')
        ->assertSee('◎')
        ->assertDontSee('<svg', false);
});

it('shows a line icon instead of a glyph on the home services', function () {
    $this->get('/')->assertSee('data-service-icon="zero-to-one-product-build"', false);
});

it('centres the hero over an animated dot background', function () {
    $this->get('/')
        ->assertSee('data-hero-dots', false)
        ->assertSeeInOrder(['data-hero', 'text-center', 'page-title'], false);
});

it('uses one page title style on the home, about, work and blog pages', function (string $path) {
    $this->get($path)->assertSee('class="page-title', false);
})->with([
    'home' => '/',
    'about' => '/about',
    'work' => '/work',
    'blog' => '/blog',
]);

it('adds the FeedForward testimonial from Mindera', function () {
    $testimonial = Testimonial::query()->where('name', 'Diogo Pereira')->first();

    expect($testimonial)->not->toBeNull()
        ->and($testimonial->role)->toBe('Product Manager')
        ->and($testimonial->company)->toBe('Mindera')
        ->and($testimonial->is_active)->toBeTruthy()
        ->and($testimonial->content)->toContain('FeedForward')
        ->and($testimonial->content)->toContain('design system')
        ->and($testimonial->content)->not->toContain('Figma');

    Testimonial::query()->create([
        'name' => 'Earlier Client',
        'company' => 'Earlier Company',
        'content' => 'An earlier testimonial.',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    expect(Testimonial::active()->first()->name)->toBe('Diogo Pereira');

    $this->get('/')->assertSee('Diogo Pereira')->assertSee('Product Manager · Mindera');
});

it('shows next year as the availability year during December', function () {
    Carbon::setTestNow('2026-12-19 10:00:00');

    $this->get('/')
        ->assertSee('Available 2027')
        ->assertSee('new projects in 2027')
        ->assertDontSee('Available 2026');
});

it('shows the current year as the availability year before December', function () {
    Carbon::setTestNow('2027-06-01 10:00:00');

    $this->get('/contact')->assertSee('Available for new projects — 2027');
});

it('offers building products end to end as the first service', function () {
    expect(Service::active()->first()->title)->toBe('Product Build')
        ->and(Service::active()->count())->toBe(6);

    $this->get('/')->assertSee('How I can help')->assertSee('Product Build')->assertDontSee('0→1 Product Build');
});

it('no longer describes engineering skills as still growing', function () {
    $this->get('/about')
        ->assertDontSee('Growing fast')
        ->assertSee('Engineering · In production');
});

it('drops the made-up about headline and shows the stored about title', function () {
    $this->get('/about')
        ->assertDontSee('Designer by trade')
        ->assertDontSee('Engineer by choice')
        ->assertSee('<span class="sr-only">Designer. Builder. Systems thinker.</span>', false);
});

it('tells the design story first and then the whole build process on the about page', function () {
    $this->get('/about')
        ->assertSee("I'm Thiago Rodrigues, a Software Designer and Product Engineer with 10+ years of experience in product and software design.", false)
        ->assertSee("For many years I've led end-to-end design for enterprise SaaS, fintech and healthcare platforms", false)
        ->assertSee('From there, my work grew into engineering, covering the whole process: research, interface, front end, back end, testing and QA, deploy and SEO, all in one <span class="whitespace-nowrap">AI-native workflow.</span>', false)
        ->assertDontSee('Today I take on')
        ->assertSee('across Europe, the UK and&nbsp;the&nbsp;US.', false)
        ->assertDontSee('nothing lost in translation');
});

it('keeps the about text setting in line with the about page', function () {
    expect(Setting::get('about_text'))
        ->toContain("For many years I've led end-to-end design")
        ->toContain('From there, my work grew into engineering, covering the whole process:')
        ->not->toContain('Today I take on')
        ->toContain('all in one AI-native&nbsp;workflow.')
        ->not->toContain('nothing lost in translation');
});

it('lists the skills with craft before build', function () {
    $this->get('/about')
        ->assertSeeInOrder(['Design Core', 'Craft & Workflow', 'Build & Ship'], false)
        ->assertSee('Process & Tools · 8+ yrs', false)
        ->assertSee('Rapid prototyping')
        ->assertSee('Service Design')
        ->assertSee('Workshop Facilitation')
        ->assertDontSee('Principle, Framer')
        ->assertSee('Native iOS & Android')
        ->assertSee('MySQL / PostgreSQL')
        ->assertSee('AI-native workflows (Claude, Codex)');
});

it('shows the current Thr33 Labs role and the Mindera contract in the timeline', function () {
    $this->get('/about')
        ->assertSeeInOrder([
            '2025 — Present', 'Software Designer, Product Engineer & Consultant', 'Thr33 Labs (Portugal)',
            '2026 — 2026', 'Product Designer', 'Mindera (Portugal - Contract)',
            '2023 — 2025', 'User Experience Designer', 'McKesson',
        ]);
});

it('keeps settings edited by hand and can be rolled back when the wording order changes', function () {
    $migration = require collect(glob(database_path('migrations/*_put_software_designer_first_in_settings.php')))->sole();

    $migration->down();
    expect(Setting::get('hero_title'))->toBe('Product Engineer.')
        ->and(Setting::get('job_title'))->toBe('Product Engineer')
        ->and(Setting::get('about_text'))->toContain('a Product Engineer with');

    Setting::set('site_tagline', 'Edited by hand');
    $migration->up();
    $migration->up();
    expect(Setting::get('hero_title'))->toBe('Software Designer.')
        ->and(Setting::get('hero_secondary_title'))->toBe('Product Engineer.')
        ->and(Setting::get('job_title'))->toBe('Software Designer, Product Engineer')
        ->and(Setting::get('site_tagline'))->toBe('Edited by hand');
});
