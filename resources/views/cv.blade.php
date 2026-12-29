<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thiago Rodrigues — Software Designer, Product Engineer CV</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    @include('partials.cv-styles')
</head>
<body>

<button class="cv-print-btn" onclick="window.print()">Export PDF →</button>

{{-- HEADER --}}
<header class="cv-header">
    <div class="cv-identity">
        <h1 class="cv-name">Thiago Rodrigues</h1>
        <p class="cv-role"><span>Software Designer</span><span>Product Engineer</span></p>
    </div>
    <div class="cv-contacts">
        <a href="mailto:thgo.me@outlook.com">thgo.me@outlook.com</a>
        <span>+351 939 341 853</span>
        <span>Portfolio:<a href="https://thgo.me" target="_blank">www.thgo.me</a></span>
        <a href="https://linkedin.com/in/thgorodrigues" target="_blank">linkedin.com/in/thgorodrigues</a>
    </div>
</header>

{{-- PROFILE --}}
<section class="cv-section">
    <h2 class="cv-section-title">Profile</h2>
    <p class="cv-profile">Software Designer and Product Engineer with 10+ years in product and software design. I've led end-to-end design for enterprise SaaS, fintech and healthcare platforms. From there, my work grew into engineering: research, interface, front end, back end, testing and QA, deploy and SEO. Worked with teams in the USA, UK, Portugal, Ireland, Chile and Brazil.</p>
</section>

{{-- SKILLS --}}
<section class="cv-section">
    <h2 class="cv-section-title">Skills & Expertise</h2>
    <div class="cv-skills-grid">
        <div class="cv-skill-block">
            <div class="cv-skill-label">Design Core · 10+ yrs</div>
            Product Design, UX Research, User Flows & Journey Maps, Interaction Design, Visual Design, Design Systems, Information Architecture, Accessibility (WCAG), Responsive & Adaptive Design
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Craft & Workflow · 8+ yrs</div>
            Figma (Auto Layout, Variants, Variables) & FigJam, Adobe Photoshop & Illustrator, Wireframing & rapid prototyping, User Testing & Analytics, Design Tokens & Theming, Storybook, Jira, Agile / Scrum / Kanban, Stakeholder Management, Cross-functional Leadership
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Build & Ship · In production</div>
            Laravel / PHP, Filament / Livewire, HTML / CSS, Tailwind CSS, JavaScript / TypeScript, React / Next.js, Native iOS & Android, MySQL / PostgreSQL, Forge / Hetzner / CI, AI-native workflows (Claude, Codex)
        </div>
    </div>
</section>

{{-- EXPERIENCE --}}
<section class="cv-section">
    <h2 class="cv-section-title">Work Experience</h2>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Software Designer, Product Engineer & Consultant</span>
            <span class="cv-job-dates">Aug 2025 – Present</span>
        </div>
        <div class="cv-job-company">Thr33 Labs · Portugal</div>
        <ul>
            <li>Leading product strategy, design, and development across digital products for the Portuguese market — operating as an end-to-end practitioner across CX/UX, usability and accessibility principles, front end, back end, and ops.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Product Designer</span>
            <span class="cv-job-dates">Aug 2026 – Dec 2026</span>
        </div>
        <div class="cv-job-company">Mindera · Portugal (Contract)</div>
        <ul>
            <li>Led UX/UI projects as a Product Designer with Figma AI and FE agents across different industries; created and governed the FeedForward Design System (96 components, 390 variants, light and dark tokens) for other designers to use, with developer handoff</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">User Experience Designer</span>
            <span class="cv-job-dates">May 2023 – Jul 2025</span>
        </div>
        <div class="cv-job-company">McKesson via Randstad Digital · Texas, USA remote</div>
        <ul>
            <li>Led end-to-end design across discovery, definition, and delivery for an enterprise healthcare distribution platform; conducted user interviews, facilitated cross-functional workshops, and mapped complex workflows to identify friction points and growth opportunities</li>
            <li>Designed high-fidelity interfaces and contributed components to a large-scale Design System with usability and accessibility principles across multiple product squads, introducing design review rituals and aligning decisions with measurable OKRs</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX/UI Designer</span>
            <span class="cv-job-dates">Feb 2023 – May 2023</span>
        </div>
        <div class="cv-job-company">BladeInsight · Lisbon, Portugal</div>
        <ul>
            <li>Established UX practices and design maturity from zero for a renewable energy startup building Web Inspection and Robotics Control platforms</li>
            <li>Initiated the product Design System with dynamic, reusable Figma components; conducted user interviews and usability tests, applying accessibility principles, across technical and non-technical profiles</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX Generalist</span>
            <span class="cv-job-dates">Apr 2021 – Feb 2023</span>
        </div>
        <div class="cv-job-company">MindTools via DevSquad · Edinburgh, UK remote</div>
        <ul>
            <li>Shaped B2B and B2C product experiences for a learning platform with 2M+ professionals, contributing to measurable improvements in engagement and feature adoption</li>
            <li>Built Design System components in Figma with usability and accessibility principles, ran discovery workshops, and conducted ongoing user research including moderated usability tests and behavioural analysis</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Service Designer</span>
            <span class="cv-job-dates">Mar 2019 – Mar 2021</span>
        </div>
        <div class="cv-job-company">Montepascual · Ceará, Brazil</div>
        <ul>
            <li>Managed teams, projects, and events under SDG Actions, Customer Experience, Branding, Marketing, and Sales Strategy.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX/UI Designer</span>
            <span class="cv-job-dates">Dec 2015 – Mar 2019</span>
        </div>
        <div class="cv-job-company">Progress Systems · Dublin, Ireland</div>
        <ul>
            <li>Designed financial websites, online banking, and mobile banking experiences end-to-end with usability and accessibility principles; delivered 200+ CSS components, a full UI Design System, and measurable CTR improvements</li>
        </ul>
    </div>

    
</section>

{{-- EDUCATION + LANGUAGES --}}
<section class="cv-section education">
    <div class="cv-two-col">
        <div>
            <h2 class="cv-section-title">Education</h2>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">Industrial Automation & Robotics</div>
                    <div class="cv-edu-school">CENFIM · Caldas da Rainha, Portugal</div>
                </div>
                <span class="cv-edu-year">2026–2028</span>
            </div>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">Advanced Programme in Design Thinking</div>
                    <div class="cv-edu-school">IADE – Faculty of Design and Technology · Lisbon</div>
                </div>
                <span class="cv-edu-year">2022–2023</span>
            </div>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">BSc in Information Technology</div>
                    <div class="cv-edu-school">College of Computing Technology · Dublin, Ireland</div>
                </div>
                <span class="cv-edu-year">2015–2018</span>
            </div>
        </div>
        <div>
            <h2 class="cv-section-title">Languages</h2>
            <div class="cv-lang-item">
                <span>English</span>
                <span class="cv-lang-level">C1 — Full Professional</span>
            </div>
            <div class="cv-lang-item">
                <span>Spanish</span>
                <span class="cv-lang-level">B1 — Working Proficiency</span>
            </div>
            <div class="cv-lang-item">
                <span>Portuguese</span>
                <span class="cv-lang-level">Native</span>
            </div>

            <!-- h2 class="cv-section-title" style="margin-top:1rem">Recognition</h2>
            <div style="font-size:0.78rem; line-height:1.6; color: var(--color-text-muted, #555)">
                <div>🥇 1st Place — Startup Weekend Limerick</div>
                <div style="font-size:0.72rem">Google for Entrepreneurs · Ireland · 2015</div>
                <div style="margin-top:0.4rem">🥈 2nd Place — Startup Weekend Utrecht</div>
                <div style="font-size:0.72rem">Google for Entrepreneurs · Netherlands · 2017</div>
            </div -->
        </div>
    </div>
</section>

</body>
</html>
