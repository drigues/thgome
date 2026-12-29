<?php

it('presents the CV as a Software Designer and Product Engineer', function () {
    $this->get('/cv')
        ->assertSuccessful()
        ->assertSee('<title>Thiago Rodrigues — Software Designer, Product Engineer CV</title>', false)
        ->assertSeeInOrder([
            '<h1 class="cv-name">Thiago Rodrigues</h1>',
            '<p class="cv-role">',
            '<span>Software Designer</span>',
            '<span>Product Engineer</span>',
            '</p>',
        ], false)
        ->assertDontSee('Product Engineer / Software Designer')
        ->assertDontSee('Product Builder')
        ->assertDontSee('Product Designer CV');
});

it('opens the CV profile with the same story as the about page', function () {
    $this->get('/cv')
        ->assertSee('Software Designer and Product Engineer with 10+ years in product and software design')
        ->assertSee('From there, my work grew into engineering: research, interface, front end, back end, testing and QA, deploy and SEO.', false)
        ->assertDontSee('Today I take on');
});

it('keeps the CV profile short enough for a one page CV', function () {
    $html = $this->get('/cv')->getContent();

    preg_match('/<p class="cv-profile">(.*?)<\/p>/s', $html, $profile);

    expect(mb_strlen(trim($profile[1] ?? '')))->toBeGreaterThan(0)->toBeLessThanOrEqual(360);
});

it('lists the same three skill blocks as the about page', function () {
    $this->get('/cv')
        ->assertSeeInOrder([
            'Design Core · 10+ yrs',
            'Craft & Workflow · 8+ yrs',
            'Build & Ship · In production',
        ], false)
        ->assertSee('Native iOS & Android', false)
        ->assertSee('Laravel / PHP, Filament / Livewire, HTML / CSS, Tailwind CSS, JavaScript / TypeScript', false)
        ->assertDontSee('Alpine.js')
        ->assertSee('MySQL / PostgreSQL')
        ->assertSee('AI-native workflows (Claude, Codex)');
});

it('shows Thr33 Labs and Mindera with the roles and dates of the about page', function () {
    $this->get('/cv')
        ->assertSeeInOrder([
            'Software Designer, Product Engineer &amp; Consultant', 'Aug 2025 – Present', 'Thr33 Labs · Portugal',
            'Product Designer', 'Aug 2026 – Dec 2026', 'Mindera · Portugal (Contract)',
            'User Experience Designer', 'McKesson',
        ], false)
        ->assertSee('Led UX/UI projects as a Product Designer with Figma AI and FE agents across different industries')
        ->assertDontSee('Leading UX/UI projects')
        ->assertDontSee('At Mindera -')
        ->assertDontSee('Ago 2025');
});

it('keeps the work history edited by hand', function () {
    $this->get('/cv')
        ->assertSeeInOrder(['Service Designer', 'Montepascual', 'UX/UI Designer', 'Progress Systems'])
        ->assertSee('Leading product strategy, design, and development across digital products for the Portuguese market')
        ->assertSee('across CX/UX, usability and accessibility principles')
        ->assertDontSee('CX/UX,usability');
});

it('tidies the wording of the work history', function () {
    $this->get('/cv')
        ->assertSee('Mar 2019 – Mar 2021')
        ->assertSee('Montepascual · Ceará, Brazil')
        ->assertSee('enterprise healthcare distribution platform; conducted user interviews')
        ->assertSee('conducted user interviews and usability tests, applying accessibility principles, across technical and non-technical profiles')
        ->assertSee('front end, back end, and ops.')
        ->assertDontSee('Mar 2019 — Mar 2021')
        ->assertDontSee('Montepascual·')
        ->assertDontSee('platform - Conducted')
        ->assertDontSee('and OPS.');
});

it('writes CENFIM in capitals on the CV', function () {
    $this->get('/cv')
        ->assertSee('CENFIM · Caldas da Rainha, Portugal')
        ->assertDontSee('Cenfim');
});

it('tells the same story as the CV on the about page', function () {
    $this->get('/about')
        ->assertSee('learning platform with 2M+ professionals')
        ->assertDontSee('24M-user')
        ->assertSee('Designed financial websites, online banking, and mobile banking experiences end-to-end with usability and accessibility principles; delivered 200+ CSS components, a full UI Design System, and measurable CTR improvements')
        ->assertDontSee('payment processing dashboards')
        ->assertSee('IADE – Faculty of Design and Technology')
        ->assertSee('Advanced Programme in Design Thinking</p>', false)
        ->assertDontSee('Universidade Europeia')
        ->assertDontSee('Design Thinking and Innovation');
});

it('names the design tools and deliverables recruiters look for', function (string $path, array $terms) {
    $html = html_entity_decode($this->get($path)->assertSuccessful()->getContent());

    expect($html)->toContain(...$terms);
})->with([
    'english' => ['/cv', ['Auto Layout, Variants, Variables', 'Adobe Photoshop & Illustrator', 'User Flows & Journey Maps', 'Wireframing', 'Jira', 'HTML / CSS']],
    'portuguese' => ['/cv-pt', ['Auto Layout, Variants, Variables', 'Adobe Photoshop e Illustrator', 'User Flows e Journey Maps', 'Wireframes', 'Jira', 'HTML / CSS']],
    'about' => ['/about', ['Adobe Photoshop & Illustrator', 'HTML / CSS']],
]);

it('shows the design system work at Mindera and McKesson', function () {
    $this->get('/cv')
        ->assertSee('created and governed the FeedForward Design System (96 components, 390 variants, light and dark tokens)')
        ->assertSee('contributed components to a large-scale Design System');

    $this->get('/cv-pt')
        ->assertSee('criação e governance do Design System do FeedForward (96 componentes, 390 variants, tokens light e dark)')
        ->assertSee('contributo com componentes para um Design System de grande escala');
});

it('describes roles that ended in the past tense', function (string $path) {
    $this->get($path)
        ->assertSee('Managed teams, projects, and events')
        ->assertDontSee('Managing teams')
        ->assertDontSee('Establishing UX');
})->with(['/cv', '/about']);
