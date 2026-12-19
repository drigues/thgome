<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thiago Rodrigues — Product Engineer CV</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Screen styles */
        body {
            font-family: var(--font-body, 'Inter', sans-serif);
            background-color: var(--color-bg, #F5F4F0);
            color: var(--color-text, #111111);
            max-width: 860px;
            margin: 0 auto;
            padding: 2rem 2rem;
        }

        .cv-header { margin-bottom: 1.2rem; }
        .cv-identity { display: flex; align-items: center; gap: 0.9rem; margin-bottom: 0.75rem; }
        .cv-name { font-family: 'Syne', sans-serif; font-size: 2.5rem; font-weight: 800; line-height: 1; margin: 0; }
        .cv-role { font-family: 'Syne', sans-serif; display: flex; flex-direction: column; gap: 0.15em; font-size: 0.8rem; font-weight: 600; line-height: 1.1; color: var(--color-accent, #111); text-transform: uppercase; letter-spacing: 0.1em; margin: 0; padding-left: 0.9rem; border-left: 1px solid currentColor; }
        .cv-contacts { display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; color: var(--color-text-muted, #555); }
        .cv-contacts a { color: inherit; text-decoration:underline; }

        .cv-section { margin-bottom: 1rem; }
        .cv-section-title {
            font-family: 'Syne', sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--color-accent, #111);
            border-top: 1px solid currentColor;
            padding: 0.25rem 0 0.5rem;
            margin-top: 0.875rem;
        }

        .cv-profile { font-size: 0.85rem; line-height: 1.7; color: var(--color-text-muted, #111); }

        .cv-skills-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .cv-skill-block { font-size: 0.78rem; line-height: 1.6; }
        .cv-skill-label { font-weight: 600; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-text-muted, #111); margin-bottom: 0.2rem; }

        .cv-job { margin-bottom: 1rem; }
        .cv-job-header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.2rem; }
        .cv-job-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 0.9rem; }
        .cv-job-dates { font-size: 0.75rem; color: var(--color-text-muted, #111); font-family: 'Inter', monospace; white-space: nowrap; }
        .cv-job-company { font-size: 0.78rem; font-weight:600; color: var(--color-text-muted, #111); margin-bottom: 0.4rem; }
        .cv-job ul { margin: 0; padding-left: 1rem; }
        .cv-job ul li { font-size: 0.8rem; line-height: 1.6; color: var(--color-text-muted, #111); margin-bottom: 0.15rem; list-style-type: disc; }

        .cv-edu-item { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.5rem; }
        .cv-edu-degree { font-weight: 600; font-size: 0.83rem; }
        .cv-edu-school { font-size: 0.78rem; color: var(--color-text-muted, #111); }
        .cv-edu-year { font-size: 0.75rem; color: var(--color-text-muted, #111); white-space: nowrap; }

        .cv-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }

        .cv-lang-item { display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 0.35rem; }
        .cv-lang-level { color: var(--color-text-muted, #111); font-size: 0.75rem; }

        .cv-print-btn {
            position: fixed; bottom: 2rem; right: 2rem;
            background: var(--color-accent, #111);
            color: var(--color-bg, #F5F4F0);
            border: none; padding: 0.75rem 1.5rem;
            font-family: 'Syne', sans-serif; font-weight: 700;
            font-size: 0.85rem; border-radius: 999px;
            cursor: pointer; letter-spacing: 0.05em;
        }

        /* PRINT STYLES — A4, one page */
        @media print {
            @page {
                size: A4;
                margin: 11mm 14mm;
            }

            html { background: white !important; }

            body {
                background: white !important;
                color: #111 !important;
                max-width: 100%;
                padding: 0;
                font-size: 9pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .cv-print-btn { display: none !important; }

            .cv-identity { gap: 8pt; margin-bottom: 7pt; }
            .cv-name { font-size: 22pt; }
            .cv-role { font-size: 7pt; padding-left: 8pt; }
            .cv-contacts { font-size: 7.5pt; gap: 0.6rem; }
            .cv-section-title { font-size: 6pt; margin-top: 7pt; padding: 3pt 0 5pt; }
            .cv-profile { font-size: 8pt; line-height: 1.45; }
            .cv-job-header { margin-bottom: 1pt; }
            .cv-job-title { font-size: 8.5pt; }
            .cv-job-dates { font-size: 7.5pt; }
            .cv-job-company { font-size: 7.5pt; margin-bottom: 2pt; }
            .cv-job ul li { font-size: 7.5pt; line-height: 1.45; margin-bottom: 1pt; }
            .cv-edu-item { margin-bottom: 3pt; }
            .cv-edu-degree { font-size: 7.5pt; }
            .cv-edu-school, .cv-edu-year { font-size: 7pt; }
            .cv-lang-item { font-size: 7.5pt; margin-bottom: 2pt; }
            .cv-lang-level { font-size: 7pt; }
            .cv-skills-grid { gap: 10pt; }
            .cv-skill-block { font-size: 7pt; line-height: 1.45; }
            .cv-skill-label { font-size: 6pt; margin-bottom: 1pt; }

            .cv-header { padding-bottom: 0; margin-bottom: 6pt; }
            .cv-section { margin-bottom: 6pt; }
            .cv-job { margin-bottom: 7pt; }
            .cv-job:last-child { margin-bottom: 0; }

            /* Force page break before education if needed */
            .cv-section.education { page-break-before: auto; }

            /* Accent color in print */
            .cv-section-title, .cv-role { color: #1a1a1a !important; }
        }
    </style>
</head>
<body>

<button class="cv-print-btn" onclick="window.print()">Export PDF →</button>

{{-- HEADER --}}
<header class="cv-header">
    <div class="cv-identity">
        <h1 class="cv-name">Thiago Rodrigues</h1>
        <p class="cv-role"><span>Product Engineer</span><span>Software Designer</span></p>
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
    <p class="cv-profile">Product Engineer with 10+ years of experience in product and software design. I've led end-to-end design for enterprise SaaS, fintech and healthcare platforms. From there, my work grew into engineering: research, interface, front end, back end, testing and QA, deploy and SEO. Worked with teams in the USA, UK, Portugal, Ireland, Chile and Brazil.</p>
</section>

{{-- SKILLS --}}
<section class="cv-section">
    <h2 class="cv-section-title">Skills & Expertise</h2>
    <div class="cv-skills-grid">
        <div class="cv-skill-block">
            <div class="cv-skill-label">Design Core · 10+ yrs</div>
            Product Design, UX Research, Interaction Design, Visual Design, Design Systems, Information Architecture, Accessibility (WCAG), Responsive & Adaptive Design
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Craft & Workflow · 8+ yrs</div>
            Figma & FigJam, Rapid prototyping, User Testing & Analytics, Design Tokens & Theming, Storybook, Agile / Scrum / Kanban, Stakeholder Management, Cross-functional Leadership
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Build & Ship · In production</div>
            Laravel / PHP, Filament / Livewire, Tailwind CSS, JavaScript / TypeScript, React / Next.js, Native iOS & Android, MySQL / PostgreSQL, Forge / Hetzner / CI, AI-native workflows (Claude, Codex)
        </div>
    </div>
</section>

{{-- EXPERIENCE --}}
<section class="cv-section">
    <h2 class="cv-section-title">Work Experience</h2>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Software Designer / Product Engineer & Consultant</span>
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
            <li>Leading UX/UI projects as a Product Designer with Figma AI and FE agents across different industries.</li>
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
            <li>Designed high-fidelity interfaces within a large-scale Design System with usability and accessibility principles across multiple product squads, introducing design review rituals and aligning decisions with measurable OKRs</li>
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
            <li>Managing teams, projects, and events under SDG Actions, Customer Experience, Branding, Marketing, and Sales Strategy.</li>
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
