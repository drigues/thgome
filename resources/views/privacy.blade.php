<x-app-layout :metaTitle="'Privacy'" :metaDescription="'How thgo.me uses Google Analytics, which cookies it sets and how to change your choice.'">

<section class="pt-24 md:pt-40 pb-12">
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto">
            <p class="text-[var(--color-accent)] font-mono text-xs tracking-[0.25em] uppercase mb-8">Privacy</p>
            <h1 class="font-heading font-extrabold leading-none text-[clamp(40px,7vw,96px)] mb-6">Privacy policy</h1>
            <p class="text-[var(--color-text-muted)] text-sm">Last updated: 16 December 2026</p>
        </div>
    </div>
</section>

<section class="pb-32">
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto prose-portfolio">
            <h2>Who is responsible</h2>
            <p>
                This website is run by Thiago Rodrigues, based in Portugal, who decides how the data
                described here is used. For any question about your data, write to
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
            </p>

            <h2>Google Analytics</h2>
            <p>
                With your consent, this site uses Google Analytics 4 to understand which pages are visited
                and how the site can be improved. Nothing is sent to Google before you click «Accept»:
                until then the analytics script is not even downloaded.
            </p>
            <p>When you accept, Google Analytics collects:</p>
            <ul>
                <li>the pages you visit, the page you came from and how long you stay;</li>
                <li>the type of device, operating system, browser, screen size and language;</li>
                <li>an approximate location (country and city), worked out from your IP address, which Google Analytics 4 does not store;</li>
                <li>a random identifier kept in the <strong>_ga</strong> cookie, so that repeat visits can be counted.</li>
            </ul>
            <p>
                Google signals and ad personalisation are turned off, and the data is not used for advertising
                or combined with other data to identify you.
            </p>

            <h2>Legal basis</h2>
            <p>
                Analytics relies only on your consent (article 6(1)(a) of the GDPR and article 5 of Portuguese
                Law 41/2004). You can withdraw it at any time, as easily as you gave it, through
                «Cookie settings» at the bottom of every page. Declining has no effect on how the site works.
            </p>

            <h2>Retention</h2>
            <p>
                Google Analytics keeps the event data for <strong>14 months</strong>, after which it is deleted
                automatically. The analytics cookies expire after 13 months.
            </p>

            <h2>Who receives the data</h2>
            <p>
                Google Ireland Limited processes the analytics data on my behalf. Google may transfer it to the
                United States, under the EU–US Data Privacy Framework and the European Commission's standard
                contractual clauses. See
                <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Google's privacy policy</a>.
            </p>

            <h2>Cookies</h2>
            <ul>
                <li><strong>thgo_consent</strong>: remembers whether you accepted or declined analytics. Set only once you choose, kept for 6 months.</li>
                <li><strong>_ga</strong> and <strong>_ga_&lt;id&gt;</strong>: Google Analytics, only after you accept. They tell visits apart and expire after 13 months. Declining deletes them.</li>
                <li><strong>{{ config('session.cookie') }}</strong> and <strong>XSRF-TOKEN</strong>: strictly necessary for the site to work and to protect the contact form. They expire after {{ config('session.lifetime') }} minutes without activity.</li>
            </ul>

            <h2>Contact form</h2>
            <p>
                If you write to me through the contact form, I receive your name, email address, subject and
                message, so that I can reply. They are used for nothing else and kept only for as long as
                the conversation needs.
            </p>

            <h2>Your rights</h2>
            <p>
                You can ask to access, correct or delete your data, to restrict or object to its use, and to
                receive it in a portable format, by writing to
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. You can also complain to the
                Portuguese data protection authority,
                <a href="https://www.cnpd.pt" target="_blank" rel="noopener noreferrer">CNPD</a>.
            </p>
        </div>
    </div>
</section>

</x-app-layout>
