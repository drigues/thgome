<x-app-layout :metaTitle="'About'">

{{-- HERO --}}
<section class="pt-24 md:pt-40 pb-20">
    <div class="container mx-auto px-6">
        <p class="text-[var(--color-accent)] font-mono text-xs tracking-[0.25em] uppercase mb-8" data-animate>About</p>
        <h1 class="page-title" data-split>{!! \App\Models\Setting::get('about_title', 'Designer. Builder.<br>Systems thinker.') !!}</h1>
    </div>
</section>

{{-- BIO --}}
<section class="pb-32">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div data-animate>
                <p class="text-[var(--color-text-muted)] text-lg leading-relaxed mb-6">
                    I'm Thiago Rodrigues, a Product Engineer with 10+ years of experience in product and software design.
                </p>
                <p class="text-[var(--color-text-muted)] text-lg leading-relaxed mb-6">
                    For many years I've led end-to-end design for enterprise SaaS, fintech and healthcare platforms, shipping products used by thousands of people. From there, my work grew into engineering, covering the whole process: research, interface, front end, back end, testing and QA, deploy and SEO, all in one <span class="whitespace-nowrap">AI-native workflow.</span>
                </p>
                <p class="text-[var(--color-text-muted)] text-lg leading-relaxed">
                    Based in Portugal, working with teams and founders across Europe, the UK and&nbsp;the&nbsp;US.
                </p>
            </div>
            <div data-animate>
                @if(\App\Models\Setting::get('about_cv_url'))
                <a href="{{ asset('storage/' . \App\Models\Setting::get('about_cv_url')) }}" target="_blank"
                   class="inline-flex items-center gap-3 bg-[var(--color-accent)] text-[var(--color-bg)] font-semibold px-8 py-4 rounded-full hover:bg-[var(--color-accent-dark)] transition-colors mb-8">
                    Download CV ↓
                </a>
                @endif
                <div class="grid grid-cols-3 gap-4">
                    @foreach([['EN','C1'],['ES','B1'],['PT','Native']] as $lang)
                    <div class="border border-[var(--color-border)] rounded-xl p-4 text-center">
                        <p class="font-heading font-bold text-2xl text-[var(--color-accent)]">{{ $lang[0] }}</p>
                        <p class="text-[var(--color-text-muted)] text-xs mt-1">{{ $lang[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


{{-- EDUCATION --}}
<section class="py-16">
    <div class="container mx-auto px-6">
        <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-4" data-animate>Education</p>
        <h2 class="font-heading font-bold text-4xl md:text-5xl mb-16" data-animate>Academic Background</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest mb-2">2026 — 2028</p>
                <h3 class="font-heading font-semibold text-xl mb-1">CENFIM</h3>
                <p class="text-[var(--color-text-muted)] text-sm font-semibold">Technical in Robotics and Industrial Automation</p>
                <p class="text-[var(--color-text-muted)] text-sm mt-1">Caldas da Rainha, Portugal</p>
            </div>
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest mb-2">2022 — 2023</p>
                <h3 class="font-heading font-semibold text-xl mb-1">IADE – Faculty of Design and Technology</h3>
                <p class="text-[var(--color-text-muted)] text-sm font-semibold">Advanced Programme in Design Thinking</p>
                <p class="text-[var(--color-text-muted)] text-sm mt-1">Lisbon, Portugal</p>
            </div>
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest mb-2">2015 — 2018</p>
                <h3 class="font-heading font-semibold text-xl mb-1">College of Computing Technology</h3>
                <p class="text-[var(--color-text-muted)] text-sm font-semibold">Bachelor of Science in Information Technology</p>
                <p class="text-[var(--color-text-muted)] text-sm mt-1">Dublin, Ireland</p>
            </div>
        </div>
    </div>
</section>

{{-- SKILLS --}}
<section class="py-32">
    <div class="container mx-auto px-6">
        <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-4" data-animate>Skills</p>
        <h2 class="font-heading font-bold text-4xl md:text-5xl mb-16" data-animate>What I bring</h2>
        <div class="grid md:grid-cols-3 gap-8">
            {{-- Foundation --}}
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-2">Foundation · 10+ yrs</p>
                <h3 class="font-heading font-semibold text-xl mb-6">Design Core</h3>
                <ul class="space-y-3 text-[var(--color-text-muted)] text-sm">
                    @foreach(['Product Design','UX Research','Interaction Design','Visual Design','Design Systems','Information Architecture','Accessibility (WCAG)','Responsive & Adaptive Design','Service Design'] as $skill)
                    <li class="flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-[var(--color-accent)]"></span>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            {{-- Process & Tools --}}
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-2">Process & Tools · 8+ yrs</p>
                <h3 class="font-heading font-semibold text-xl mb-6">Craft & Workflow</h3>
                <ul class="space-y-3 text-[var(--color-text-muted)] text-sm">
                    @foreach(['Figma & FigJam','Rapid prototyping','User Testing & Analytics','Design Tokens & Theming','Storybook','Agile / Scrum / Kanban','Stakeholder Management','Cross-functional Leadership','Workshop Facilitation'] as $skill)
                    <li class="flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-[var(--color-accent)]"></span>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
            {{-- Engineering --}}
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-2">Engineering · In production</p>
                <h3 class="font-heading font-semibold text-xl mb-6">Build & Ship</h3>
                <ul class="space-y-3 text-[var(--color-text-muted)] text-sm">
                    @foreach(['Laravel / PHP','Filament / Livewire / Alpine.js','Tailwind CSS','JavaScript / TypeScript','React / Next.js','Native iOS & Android','MySQL / PostgreSQL','Forge / Hetzner / CI','AI-native workflows (Claude, Codex)'] as $skill)
                    <li class="flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-[var(--color-accent)]"></span>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- TIMELINE --}}
<section class="py-32 bg-[var(--color-bg-alt)]">
    <div class="container mx-auto px-6">
        <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-4" data-animate>Experience</p>
        <h2 class="font-heading font-bold text-4xl md:text-5xl mb-16" data-animate>Timeline</h2>
        <div class="space-y-0 border-l-2 border-[var(--color-border)] ml-4">
            @foreach([
                ['2025 — Present','Software Designer / Product Engineer & Consultant','Thr33 Labs (Portugal)','Designing, building and shipping my own products end to end: Granber, Navego and Óbidos Village Guide, from the first sketch to production and the app stores.'],
                ['2026 — 2026','Product Designer','Mindera (Portugal - Contract)','Led UX/UI projects across different industries, working with Figma AI and front-end agents, including the design system for FeedForward.'],
                ['2023 — 2025','User Experience Designer','McKesson (USA - Remote)','Enterprise healthcare platform — UX design for McKesson\'s B2B generic-drug platform, covering product recommendations, backorder communication, and cross-team journey mapping.'],
                ['2023 — 2023','UX/UI Designer','BladeInsight (Portugal - Hybrid)','Establishing UX practices and maturity across teams, unblocked key user journeys and interfaces for Web Inspection and Robotics Control platforms. '],
                ['2021 — 2023','UX Generalist','MindTools (Edinburgh/UK - Remote)','UX research, design system, and interface design for a learning platform with 2M+ professionals — covering a B2C website redesign, an internal CMS, and discovery work on search and content recommendation.'],
                ['2019 — 2021','Service Designer','Montepascual (Ceará/Brazil)','Managing teams, projects, and events for the co-brands under SDG Actions, Customer Experience, Branding, Marketing, Sales Strategy, and Social Media.'],
                ['2015 — 2019','UX/UI Designer','Progress Systems (Dublin/Ireland)','Designed financial websites, online banking, and mobile banking experiences end-to-end with usability and accessibility principles; delivered 200+ CSS components, a full UI Design System, and measurable CTR improvements.'],
                ['2011 — 2015','Web Designer','Freelancer','Consultant, product developer, and UX/UI designer delivering digital products across Ireland, Chile, and Brazil.'],
                ['2008 — 2011','Web Designer','Edson Queiroz Group (Ceará/Brazil)','Working with requirements analysis, prototyping, interaction design, user interface design, web development, usability test, and user interview for one of Brazil\'s largest conglomerates.'],
            ] as $entry)
            <div class="relative pl-10 pb-12" data-animate>
                <div class="absolute left-0 top-1 w-3 h-3 rounded-full bg-[var(--color-accent)] -translate-x-[7px]"></div>
                <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest mb-1">{{ $entry[0] }}</p>
                <h3 class="font-heading font-semibold text-xl mb-1">{{ $entry[1] }}</h3>
                <p class="font-medium text-[var(--color-text-muted)] text-sm mb-2">{{ $entry[2] }}</p>
                <p class="text-[var(--color-text-muted)] text-sm leading-relaxed">{{ $entry[3] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- RECOGNITION --}}
<section class="py-32 bg-[var(--color-bg-alt)]">
    <div class="container mx-auto px-6">
        <p class="text-[var(--color-accent)] font-mono text-xs tracking-widest uppercase mb-4" data-animate>Recognition</p>
        <h2 class="font-heading font-bold text-4xl md:text-5xl mb-16" data-animate>Awards & Features</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-heading font-bold text-3xl mb-2">Google for Entrepreneurs</p>
                <p class="font-heading font-semibold text-xl mb-3">2ND Place of Startup Weekend Utrecht (The Netherlands)</p>
                <p class="text-[var(--color-text-muted)] text-sm leading-relaxed">Gameday - Product Designer - NOV 2017</p>
            </div>
            <div class="border border-[var(--color-border)] rounded-2xl p-8" data-animate>
                <p class="text-[var(--color-accent)] font-heading font-bold text-3xl mb-2">Google for Entrepreneurs</p>
                <p class="font-heading font-semibold text-xl mb-3">Winner of Startup Weekend Limerick (Ireland)</p>
                <p class="text-[var(--color-text-muted)] text-sm leading-relaxed">Emojo Watch - Visual / User Experience Designer - NOV 2015</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-32 text-center" data-animate>
    <div class="container mx-auto px-6">
        <h2 class="font-heading font-bold text-4xl md:text-5xl mb-6">Let's work together</h2>
        <p class="text-[var(--color-text-muted)] text-lg mb-10">Taking on new projects in {{ $availabilityYear }}, from a first prototype to a live product.</p>
        <a href="{{ route('contact') }}"
           class="inline-block bg-[var(--color-accent)] text-[var(--color-bg)] font-semibold px-10 py-4 rounded-full hover:bg-[var(--color-accent-dark)] transition-colors">
            Get in touch →
        </a>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.Splitting) {
        Splitting({ target: '[data-split]', by: 'chars' });
        gsap.from('[data-split] .char', {
            y: '110%', opacity: 0, duration: 0.9,
            stagger: 0.02, ease: 'power4.out', delay: 0.2
        });
    }
});
</script>
@endpush
</x-app-layout>
