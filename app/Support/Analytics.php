<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * Google Analytics 4 behind the visitor's consent: the consent cookie is written by
 * resources/js/consent.js, and gtag.js is only rendered once it says "granted".
 */
class Analytics
{
    public const CONSENT_COOKIE = 'thgo_consent';

    public const CONSENT_GRANTED = 'granted';

    private const MEASUREMENT_ID_PATTERN = '/^G-[A-Z0-9]{4,20}$/';

    public static function measurementId(): ?string
    {
        $id = Setting::get('google_analytics_id');

        return is_string($id) && preg_match(self::MEASUREMENT_ID_PATTERN, $id) === 1 ? $id : null;
    }

    public static function isEnabled(): bool
    {
        return self::measurementId() !== null;
    }

    public static function hasConsent(Request $request): bool
    {
        return self::isEnabled()
            && $request->cookie(self::CONSENT_COOKIE) === self::CONSENT_GRANTED;
    }
}
