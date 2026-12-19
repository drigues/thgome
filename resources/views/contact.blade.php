<x-app-layout :metaTitle="'Contact'">

<section class="pt-24 md:pt-40 pb-32">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-20">
            {{-- Left: Info --}}
            <div>
                <h1 class="font-heading font-extrabold leading-none mb-10 text-[clamp(1.75rem,9vw,80px)] lg:text-[clamp(2.25rem,4.8vw,80px)]" data-split>Let's build<br>something.</h1>

                <div class="flex items-center gap-3 mb-8" data-animate>
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-[var(--color-text-muted)] text-sm">Available for new projects — {{ $availabilityYear }}</span>
                </div>

                <div class="space-y-4 mb-10" data-animate>
                    @if(\App\Models\Setting::get('contact_email'))
                    <a href="mailto:{{ \App\Models\Setting::get('contact_email') }}"
                       class="flex items-center gap-3 text-[var(--color-text-muted)] hover:text-[var(--color-accent)] transition-colors">
                        <span class="text-[var(--color-accent)]">✉</span>
                        {{ \App\Models\Setting::get('contact_email') }}
                    </a>
                    @endif
                    @if(\App\Models\Setting::get('contact_phone'))
                    <a href="tel:{{ \App\Models\Setting::get('contact_phone') }}"
                       class="flex items-center gap-3 text-[var(--color-text-muted)] hover:text-[var(--color-accent)] transition-colors">
                        <span class="text-[var(--color-accent)]">☎</span>
                        {{ \App\Models\Setting::get('contact_phone') }}
                    </a>
                    @endif
                </div>

                <p class="text-[var(--color-text-muted)] text-sm" data-animate>
                    Based in Portugal (WET/UTC+0)
                </p>
            </div>

            {{-- Right: Form --}}
            <div x-data="contactForm()" data-animate>
                <form @submit.prevent="submit" class="space-y-6" novalidate>
                    {{-- Honeypot --}}
                    <input type="text" name="website" x-model="form.website" class="hidden" tabindex="-1" autocomplete="off">

                    <div>
                        <input type="text" x-model="form.name" :class="errors.name && '!border-red-500'" placeholder="Name *"
                               class="w-full bg-[var(--color-bg-card)] border border-[var(--color-border)] rounded-lg px-5 py-4 text-[var(--color-text)] placeholder-[var(--color-text-muted)] focus:outline-none focus:border-[var(--color-accent)] transition-colors">
                        <p x-show="errors.name" x-text="errors.name" class="mt-2 text-sm text-red-600"></p>
                    </div>
                    <div>
                        <input type="email" x-model="form.email" :class="errors.email && '!border-red-500'" placeholder="Email *"
                               class="w-full bg-[var(--color-bg-card)] border border-[var(--color-border)] rounded-lg px-5 py-4 text-[var(--color-text)] placeholder-[var(--color-text-muted)] focus:outline-none focus:border-[var(--color-accent)] transition-colors">
                        <p x-show="errors.email" x-text="errors.email" class="mt-2 text-sm text-red-600"></p>
                    </div>
                    <div>
                        <input type="text" x-model="form.subject" :class="errors.subject && '!border-red-500'" placeholder="Subject"
                               class="w-full bg-[var(--color-bg-card)] border border-[var(--color-border)] rounded-lg px-5 py-4 text-[var(--color-text)] placeholder-[var(--color-text-muted)] focus:outline-none focus:border-[var(--color-accent)] transition-colors">
                        <p x-show="errors.subject" x-text="errors.subject" class="mt-2 text-sm text-red-600"></p>
                    </div>
                    <div>
                        <textarea x-model="form.message" :class="errors.message && '!border-red-500'" placeholder="Message *" rows="5"
                                  class="w-full bg-[var(--color-bg-card)] border border-[var(--color-border)] rounded-lg px-5 py-4 text-[var(--color-text)] placeholder-[var(--color-text-muted)] focus:outline-none focus:border-[var(--color-accent)] transition-colors resize-none"></textarea>
                        <p x-show="errors.message" x-text="errors.message" class="mt-2 text-sm text-red-600"></p>
                    </div>

                    <button type="submit" :disabled="loading"
                            class="w-full bg-[var(--color-accent)] text-[var(--color-bg)] font-semibold py-4 rounded-lg hover:bg-[var(--color-accent-dark)] transition-colors disabled:opacity-50">
                        <span x-show="!loading">Send Message</span>
                        <span x-show="loading">Sending...</span>
                    </button>

                    <div x-show="success" x-transition role="status" class="p-4 bg-green-600/10 border border-green-600/40 rounded-lg text-[var(--color-text)] text-sm">
                        <span class="text-green-600">✓</span> Message sent! I'll get back to you shortly.
                    </div>
                    <div x-show="error" x-transition role="alert" class="p-4 bg-red-600/10 border border-red-600/40 rounded-lg text-[var(--color-text)] text-sm">
                        <span class="text-red-600">✕</span> <span x-text="error"></span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function contactForm() {
    return {
        form: { name: '', email: '', subject: '', message: '', website: '' },
        errors: {},
        loading: false, success: false, error: '',
        async submit() {
            this.loading = true; this.success = false; this.error = ''; this.errors = {};
            try {
                const res = await fetch('{{ route("contact.submit") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.form),
                });
                if (res.status === 422) {
                    const data = await res.json();
                    this.errors = Object.fromEntries(Object.entries(data.errors || {}).map(([field, messages]) => [field, messages[0]]));
                    return;
                }
                if (res.status === 419) {
                    this.error = 'Your session expired. Please reload the page and try again.';
                    return;
                }
                if (res.status === 429) {
                    this.error = 'Too many messages in a short time. Please wait a minute and try again.';
                    return;
                }
                const data = await res.json();
                if (res.ok && data.success) {
                    this.success = true;
                    this.form = { name: '', email: '', subject: '', message: '', website: '' };
                } else {
                    this.error = 'Something went wrong. Please try again or email me directly.';
                }
            } catch {
                this.error = 'Something went wrong. Please try again or email me directly.';
            } finally { this.loading = false; }
        }
    };
}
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
