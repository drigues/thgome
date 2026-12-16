{{-- Shown by resources/js/consent.js until the visitor chooses; reopened from "Cookie settings" in the footer. --}}
<div id="cookie-banner" role="region" aria-labelledby="cookie-banner-title" hidden
     class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-lg rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg)] p-6 shadow-2xl md:inset-x-auto md:right-6 md:bottom-6">
    <p id="cookie-banner-title" class="font-heading font-bold text-base mb-2">Analytics cookies</p>
    <p class="text-[var(--color-text-muted)] text-sm leading-relaxed mb-5">
        I use Google Analytics to see which pages are visited. Its cookies are only set if you accept.
        <a href="{{ route('privacy') }}" class="underline hover:text-[var(--color-accent)]">Read the privacy policy</a>
    </p>
    <div class="flex flex-wrap gap-3">
        <button type="button" class="flex-1 rounded-full border border-[var(--color-border)] px-5 py-2.5 text-sm font-medium transition-colors hover:border-[var(--color-accent)] hover:text-[var(--color-accent)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]" data-consent="denied">Decline</button>
        <button type="button" class="flex-1 rounded-full border border-[var(--color-border)] px-5 py-2.5 text-sm font-medium transition-colors hover:border-[var(--color-accent)] hover:text-[var(--color-accent)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]" data-consent="granted">Accept</button>
    </div>
</div>
