<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Site settings that carry the Product Engineer positioning. A null old value means the
     * setting did not exist before and is removed on rollback.
     *
     * @var array<string, array{new: string, old: ?string}>
     */
    private array $settings = [
        'hero_title' => [
            'new' => 'Product Engineer.',
            'old' => 'Product Designer.',
        ],
        'hero_secondary_title' => [
            'new' => 'Software Designer.',
            'old' => null,
        ],
        'hero_subtitle' => [
            'new' => 'I design, build and ship digital products, from the first sketch to live.',
            'old' => 'Turning complex challenges into clear, purposeful digital products.',
        ],
        'seo_title_suffix' => [
            'new' => '— Product Engineer',
            'old' => '— Thiago Rodrigues · Product Designer',
        ],
        'job_title' => [
            'new' => 'Product Engineer',
            'old' => null,
        ],
        'site_tagline' => [
            'new' => 'Product Engineer · Design + Code',
            'old' => 'Product Designer · 10+ years',
        ],
        'site_description' => [
            'new' => 'Product Engineer with 10+ years in product design. I take digital products from idea to production: UX, code, deploy and growth.',
            'old' => 'Product Designer with 10+ years of experience turning complex challenges into clear, purposeful digital products.',
        ],
        'about_title' => [
            'new' => 'Designer. Builder.<br>Systems thinker.',
            'old' => 'Designer. Builder.<br>Systems thinker.',
        ],
        'about_text' => [
            'new' => '<p>I\'m Thiago Rodrigues, a Product Engineer with 10+ years of experience in product and software design.</p><p>For many years I\'ve led end-to-end design for enterprise SaaS, fintech and healthcare platforms, shipping products used by thousands of people. From there, my work grew into engineering, covering the whole process: research, interface, front end, back end, testing and QA, deploy and SEO, all in one AI-native&nbsp;workflow.</p><p>Based in Portugal, working with teams and founders across Europe, the UK and&nbsp;the&nbsp;US.</p>',
            'old' => '<p>I\'m Thiago Rodrigues — a Product Designer with 10+ years of experience turning complex challenges into clear, purposeful digital products.</p><p>I\'ve led end-to-end design for enterprise SaaS, fintech, and healthcare platforms — shipping products used by thousands. My approach blends systems thinking with hands-on prototyping and a deep understanding of front-end engineering.</p><p>Currently based in Portugal, working remotely across time zones.</p>',
        ],
    ];

    /**
     * Testimonial added with this migration, removed on rollback. Sort order 0 puts it first,
     * ahead of the existing ones, as it is the most recent experience.
     *
     * @var array{name: string, role: string, company: string, content: string, rating: int, is_active: bool, sort_order: int}
     */
    private array $testimonial = [
        'name' => 'Diogo Pereira',
        'role' => 'Product Manager',
        'company' => 'Mindera',
        'content' => 'Thiago brought dedication, creativity and true teamwork to FeedForward. It wouldn\'t be the same product without his input and the great work he did on the design system.',
        'rating' => 5,
        'is_active' => true,
        'sort_order' => 0,
    ];

    /**
     * Services keyed by slug. Slugs stay stable so existing rows are updated in place.
     *
     * @var array<string, array{title: string, description: string, icon: string, sort_order: int, is_active: bool}>
     */
    private array $services = [
        'zero-to-one-product-build' => [
            'title' => 'Product Build',
            'description' => 'From idea to live product: discovery, design, code and deploy. One person, no handoffs. Web platforms in Laravel, and mobile apps released to the App Store and Google Play.',
            'icon' => '◆',
            'sort_order' => 1,
            'is_active' => true,
        ],
        'product-design' => [
            'title' => 'Product Design',
            'description' => 'End-to-end product design, from discovery to pixel-perfect UI. Ten years of it, for enterprise platforms and growth-stage startups.',
            'icon' => '◈',
            'sort_order' => 2,
            'is_active' => true,
        ],
        'design-systems' => [
            'title' => 'Design Engineering',
            'description' => 'Design systems that live in code, not only in Figma: tokens, components and the front end that uses them.',
            'icon' => '⬡',
            'sort_order' => 3,
            'is_active' => true,
        ],
        'ux-research' => [
            'title' => 'UX Research & Audit',
            'description' => 'Interviews, usability tests, heuristic and accessibility (WCAG) audits. Findings turned into a prioritised list of what to fix first.',
            'icon' => '◉',
            'sort_order' => 4,
            'is_active' => true,
        ],
        'ai-augmented-design' => [
            'title' => 'AI-native Development',
            'description' => 'I build with AI every day, and add it to products only where it actually helps the people using them.',
            'icon' => '◇',
            'sort_order' => 5,
            'is_active' => true,
        ],
        'technical-product-consulting' => [
            'title' => 'Technical Product Consulting',
            'description' => 'For founders: what to build first, which stack, what it will cost, and what can wait.',
            'icon' => '◎',
            'sort_order' => 6,
            'is_active' => true,
        ],
        'ux-audit' => [
            'title' => 'UX Audit',
            'description' => 'Heuristic evaluation, accessibility audits (WCAG 2.1), and competitive analysis. I identify friction points and deliver actionable recommendations with clear priority.',
            'icon' => '◎',
            'sort_order' => 7,
            'is_active' => false,
        ],
    ];

    /**
     * Services as they were before this migration, for rollback.
     *
     * @var array<string, array{title: string, description: string, icon: string, sort_order: int, is_active: bool}>
     */
    private array $previousServices = [
        'product-design' => ['title' => 'Product Design', 'description' => 'End-to-end product design — from discovery and strategy through wireframes, prototypes, and pixel-perfect UI. I design systems that scale, not just screens that look good.', 'icon' => '◈', 'sort_order' => 1, 'is_active' => true],
        'ux-research' => ['title' => 'UX Research', 'description' => 'User interviews, usability testing, journey mapping, and data analysis. I turn qualitative and quantitative insights into design decisions that move metrics.', 'icon' => '◉', 'sort_order' => 2, 'is_active' => true],
        'design-systems' => ['title' => 'Design Systems', 'description' => 'Token-based design systems with component libraries, documentation, and governance. Built to bridge the gap between design tools and production code.', 'icon' => '⬡', 'sort_order' => 3, 'is_active' => true],
        'ux-audit' => ['title' => 'UX Audit', 'description' => 'Heuristic evaluation, accessibility audits (WCAG 2.1), and competitive analysis. I identify friction points and deliver actionable recommendations with clear priority.', 'icon' => '◎', 'sort_order' => 4, 'is_active' => true],
        'ai-augmented-design' => ['title' => 'AI-augmented Design', 'description' => 'Integrating AI capabilities into product experiences — from prompt engineering to designing human-in-the-loop workflows that feel natural, not forced.', 'icon' => '◆', 'sort_order' => 5, 'is_active' => true],
        'technical-product-consulting' => ['title' => 'Technical Product Consulting', 'description' => 'Strategic guidance on design-engineering alignment, front-end architecture decisions, and design operations. I speak both languages fluently.', 'icon' => '◇', 'sort_order' => 6, 'is_active' => true],
    ];

    public function up(): void
    {
        foreach ($this->settings as $key => $values) {
            $this->putSetting($key, $values['new']);
        }

        foreach ($this->services as $slug => $service) {
            $this->putService($slug, $service);
        }

        DB::table('testimonials')->updateOrInsert(
            ['name' => $this->testimonial['name'], 'company' => $this->testimonial['company']],
            [...$this->testimonial, 'updated_at' => now(), 'created_at' => now()],
        );
    }

    public function down(): void
    {
        foreach ($this->settings as $key => $values) {
            $this->putSetting($key, $values['old']);
        }

        DB::table('services')->where('slug', 'zero-to-one-product-build')->delete();

        DB::table('testimonials')
            ->where('name', $this->testimonial['name'])
            ->where('company', $this->testimonial['company'])
            ->delete();

        foreach ($this->previousServices as $slug => $service) {
            $this->putService($slug, $service);
        }
    }

    private function putSetting(string $key, ?string $value): void
    {
        if ($value === null) {
            DB::table('settings')->where('key', $key)->delete();

            return;
        }

        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'updated_at' => now(), 'created_at' => now()],
        );
    }

    /**
     * @param  array{title: string, description: string, icon: string, sort_order: int, is_active: bool}  $service
     */
    private function putService(string $slug, array $service): void
    {
        DB::table('services')->updateOrInsert(
            ['slug' => $slug],
            [...$service, 'updated_at' => now(), 'created_at' => now()],
        );
    }
};
