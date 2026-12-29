<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV Thiago Rodrigues — Software Designer, Product Engineer</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    @include('partials.cv-styles')
</head>
<body>

<a class="cv-print-btn" href="{{ asset('files/Thiago-Rodrigues-CV-PT.pdf') }}" download>Descarregar PDF ↓</a>

{{-- HEADER --}}
<header class="cv-header">
    <div class="cv-identity">
        <h1 class="cv-name">Thiago Rodrigues</h1>
        <p class="cv-role"><span>Software Designer</span><span>Product Engineer</span></p>
    </div>
    <div class="cv-contacts">
        <a href="mailto:thgo.me@outlook.com">thgo.me@outlook.com</a>
        <span>+351 939 341 853</span>
        <span>Portefólio: <a href="https://thgo.me" target="_blank">www.thgo.me</a></span>
        <a href="https://linkedin.com/in/thgorodrigues" target="_blank">linkedin.com/in/thgorodrigues</a>
    </div>
</header>

{{-- PERFIL --}}
<section class="cv-section">
    <h2 class="cv-section-title">Perfil</h2>
    <p class="cv-profile">Software Designer e Product Engineer com mais de 10 anos em design de produto e de software. Liderei o design de ponta a ponta de plataformas SaaS empresariais, fintech e de saúde. A partir daí, o meu trabalho cresceu para a engenharia: investigação, interface, front end, back end, testes e QA, deploy e SEO. Trabalhei com equipas nos EUA, Reino Unido, Portugal, Irlanda, Chile e Brasil.</p>
</section>

{{-- COMPETÊNCIAS --}}
<section class="cv-section">
    <h2 class="cv-section-title">Competências</h2>
    <div class="cv-skills-grid">
        <div class="cv-skill-block">
            <div class="cv-skill-label">Design · 10+ anos</div>
            Design de Produto, Investigação UX, User Flows e Journey Maps, Design de Interação, Design Visual, Design Systems, Arquitetura de Informação, Acessibilidade (WCAG), Design Responsivo e Adaptativo
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Prática e processo · 8+ anos</div>
            Figma (Auto Layout, Variants, Variables) e FigJam, Adobe Photoshop e Illustrator, Wireframes e prototipagem rápida, Testes com utilizadores e Analytics, Design Tokens e Theming, Storybook, Jira, Agile / Scrum / Kanban, Gestão de stakeholders, Liderança multidisciplinar
        </div>
        <div class="cv-skill-block">
            <div class="cv-skill-label">Construir e lançar · Em produção</div>
            Laravel / PHP, Filament / Livewire, HTML / CSS, Tailwind CSS, JavaScript / TypeScript, React / Next.js, iOS e Android nativos, MySQL / PostgreSQL, Forge / Hetzner / CI, Fluxos de trabalho AI-native (Claude, Codex)
        </div>
    </div>
</section>

{{-- EXPERIÊNCIA --}}
<section class="cv-section">
    <h2 class="cv-section-title">Experiência profissional</h2>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Software Designer, Product Engineer e Consultor</span>
            <span class="cv-job-dates">Ago 2025 – Presente</span>
        </div>
        <div class="cv-job-company">Thr33 Labs · Portugal</div>
        <ul>
            <li>Liderança da estratégia de produto, do design e do desenvolvimento de vários produtos digitais para o mercado português, com intervenção de ponta a ponta: CX/UX, princípios de usabilidade e acessibilidade, front end, back end e operações.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Product Designer</span>
            <span class="cv-job-dates">Ago 2026 – Dez 2026</span>
        </div>
        <div class="cv-job-company">Mindera · Portugal (Contrato)</div>
        <ul>
            <li>Liderança de projetos de UX/UI como Product Designer, com Figma AI e agentes de FE, em diferentes setores; criação e governance do Design System do FeedForward (96 componentes, 390 variants, tokens light e dark) para outros designers, com developer handoff</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">User Experience Designer</span>
            <span class="cv-job-dates">Mai 2023 – Jul 2025</span>
        </div>
        <div class="cv-job-company">McKesson via Randstad Digital · Texas, EUA (remoto)</div>
        <ul>
            <li>Liderança do design de ponta a ponta (descoberta, definição e entrega) numa plataforma empresarial de distribuição na saúde; entrevistas a utilizadores, workshops multidisciplinares e mapeamento de fluxos complexos para identificar fricções e oportunidades de crescimento</li>
            <li>Design de interfaces de alta fidelidade e contributo com componentes para um Design System de grande escala, com princípios de usabilidade e acessibilidade, em várias equipas de produto; rituais de revisão de design e decisões alinhadas com OKRs mensuráveis</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX/UI Designer</span>
            <span class="cv-job-dates">Fev 2023 – Mai 2023</span>
        </div>
        <div class="cv-job-company">BladeInsight · Lisboa, Portugal</div>
        <ul>
            <li>Criação de raiz das práticas de UX e da maturidade de design numa startup de energias renováveis que desenvolve plataformas de inspeção web e de controlo de robótica</li>
            <li>Arranque do Design System do produto, com componentes Figma dinâmicos e reutilizáveis; entrevistas a utilizadores e testes de usabilidade, com princípios de acessibilidade, junto de perfis técnicos e não técnicos</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX Generalist</span>
            <span class="cv-job-dates">Abr 2021 – Fev 2023</span>
        </div>
        <div class="cv-job-company">MindTools via DevSquad · Edimburgo, Reino Unido (remoto)</div>
        <ul>
            <li>Definição de experiências de produto B2B e B2C para uma plataforma de aprendizagem com mais de 2 milhões de profissionais, contribuindo para melhorias mensuráveis no envolvimento e na adoção de funcionalidades</li>
            <li>Criação de componentes do Design System em Figma, com princípios de usabilidade e acessibilidade; workshops de descoberta e investigação contínua com utilizadores, incluindo testes de usabilidade moderados e análise comportamental</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">Service Designer</span>
            <span class="cv-job-dates">Mar 2019 – Mar 2021</span>
        </div>
        <div class="cv-job-company">Montepascual · Ceará, Brasil</div>
        <ul>
            <li>Gestão de equipas, projetos e eventos nas áreas de Ações ODS, Experiência do Cliente, Branding, Marketing e Estratégia de Vendas.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <span class="cv-job-title">UX/UI Designer</span>
            <span class="cv-job-dates">Dez 2015 – Mar 2019</span>
        </div>
        <div class="cv-job-company">Progress Systems · Dublin, Irlanda</div>
        <ul>
            <li>Design de ponta a ponta de websites financeiros, homebanking e mobile banking, com princípios de usabilidade e acessibilidade; entrega de mais de 200 componentes CSS, de um UI Design System completo e de melhorias mensuráveis no CTR</li>
        </ul>
    </div>
</section>

{{-- FORMAÇÃO + LÍNGUAS --}}
<section class="cv-section education">
    <div class="cv-two-col">
        <div>
            <h2 class="cv-section-title">Formação</h2>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">Automação Industrial e Robótica</div>
                    <div class="cv-edu-school">CENFIM · Caldas da Rainha, Portugal</div>
                </div>
                <span class="cv-edu-year">2026–2028</span>
            </div>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">Programa Avançado em Design Thinking</div>
                    <div class="cv-edu-school">IADE – Faculdade de Design e Tecnologia · Lisboa</div>
                </div>
                <span class="cv-edu-year">2022–2023</span>
            </div>
            <div class="cv-edu-item">
                <div>
                    <div class="cv-edu-degree">BSc em Tecnologias de Informação</div>
                    <div class="cv-edu-school">College of Computing Technology · Dublin, Irlanda</div>
                </div>
                <span class="cv-edu-year">2015–2018</span>
            </div>
        </div>
        <div>
            <h2 class="cv-section-title">Línguas</h2>
            <div class="cv-lang-item">
                <span>Português</span>
                <span class="cv-lang-level">Língua materna</span>
            </div>
            <div class="cv-lang-item">
                <span>Inglês</span>
                <span class="cv-lang-level">C1 — Proficiência profissional plena</span>
            </div>
            <div class="cv-lang-item">
                <span>Espanhol</span>
                <span class="cv-lang-level">B1 — Proficiência profissional</span>
            </div>
        </div>
    </div>
</section>

</body>
</html>
