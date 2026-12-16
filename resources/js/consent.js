/* Consent for Google Analytics 4, after the thr33.xyz model.

   - Consent Mode v2 with everything denied by default; gtag.js is only requested after "Accept".
   - The choice lives in the thgo_consent cookie for 6 months; the server reads it too
     (App\Support\Analytics) and renders gtag.js on later visits.
   - "Decline" weighs the same as "Accept"; declining after accepting deletes the _ga cookies.
   - Advertising stays off: ad_storage, ad_user_data and ad_personalization are always denied.
   Without the measurement id (or without JS) there is no banner and no analytics. */

const COOKIE = 'thgo_consent';
const MAX_AGE = 60 * 60 * 24 * 180;
const GA_COOKIE_MAX_AGE = 60 * 60 * 24 * 395;
const GTAG_URL = 'https://www.googletagmanager.com/gtag/js?id=';

const measurementId = document.querySelector('meta[name="ga-measurement-id"]')?.content;

if (measurementId) {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() { window.dataLayer.push(arguments); };
    window.gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
    });

    const readChoice = () => {
        const match = document.cookie.match(new RegExp('(?:^|; )' + COOKIE + '=(granted|denied)(?:;|$)'));
        return match ? match[1] : null;
    };

    const saveChoice = (value) => {
        const secure = location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = COOKIE + '=' + value + '; max-age=' + MAX_AGE + '; path=/; SameSite=Lax' + secure;
    };

    let loaded = false;
    const loadAnalytics = () => {
        if (loaded) return;
        loaded = true;
        window.gtag('consent', 'update', { analytics_storage: 'granted' });
        window.gtag('js', new Date());
        window.gtag('config', measurementId, {
            allow_google_signals: false,
            allow_ad_personalization_signals: false,
            cookie_expires: GA_COOKIE_MAX_AGE,
        });
        if (document.querySelector('script[src^="' + GTAG_URL + '"]')) return;
        const script = document.createElement('script');
        script.async = true;
        script.src = GTAG_URL + encodeURIComponent(measurementId);
        document.head.appendChild(script);
    };

    /* Deletes _ga and _ga_<ID> on the current host and on the registrable domain (.thgo.me), where GA sets them. */
    const clearAnalyticsCookies = () => {
        const host = location.hostname;
        const domains = ['', '; domain=' + host, '; domain=.' + host.split('.').slice(-2).join('.')];
        document.cookie.split('; ').forEach((pair) => {
            const name = pair.split('=')[0];
            if (name !== '_ga' && !name.startsWith('_ga_')) return;
            domains.forEach((domain) => {
                document.cookie = name + '=; max-age=0; path=/' + domain;
            });
        });
    };

    if (readChoice() === 'granted') loadAnalytics();

    const setUpBanner = () => {
        const banner = document.getElementById('cookie-banner');
        if (!banner) return;
        let opener = null;

        const show = (from) => {
            opener = from || null;
            banner.hidden = false;
            if (opener) banner.querySelector('button').focus();
        };

        const hide = () => {
            banner.hidden = true;
            if (opener) opener.focus();
            opener = null;
        };

        banner.querySelectorAll('[data-consent]').forEach((button) => {
            button.addEventListener('click', () => {
                const value = button.getAttribute('data-consent');
                saveChoice(value);
                if (value === 'granted') {
                    loadAnalytics();
                } else {
                    window.gtag('consent', 'update', { analytics_storage: 'denied' });
                    clearAnalyticsCookies();
                }
                hide();
            });
        });

        banner.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && opener) hide();
        });

        document.querySelectorAll('[data-consent-open]').forEach((button) => {
            button.parentNode.hidden = false;
            button.addEventListener('click', () => show(button));
        });

        if (!readChoice()) show();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setUpBanner);
    } else {
        setUpBanner();
    }
}
