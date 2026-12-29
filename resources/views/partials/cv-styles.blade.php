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
                margin: 10mm 14mm;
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
