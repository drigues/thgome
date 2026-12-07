<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    private const PREVIEW_HOST_SUFFIX = '.on-forge.com';

    /**
     * Paths served by Filament and Livewire, which manage their own scripts and styles.
     *
     * @var list<string>
     */
    private const PATHS_WITHOUT_POLICY = ['admin', 'admin/*', 'livewire/*', 'filament/*'];

    /**
     * Content Security Policy for the public site: Vite bundle, inline theme and
     * Google Analytics scripts, Google Fonts, and YouTube or Vimeo embeds.
     *
     * @var array<string, list<string>>
     */
    private const CONTENT_SECURITY_POLICY = [
        'default-src' => ["'self'"],
        'script-src' => ["'self'", "'unsafe-inline'", "'unsafe-eval'", 'https://www.googletagmanager.com'],
        'style-src' => ["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com'],
        'font-src' => ["'self'", 'data:', 'https://fonts.gstatic.com'],
        'img-src' => ["'self'", 'data:', 'blob:', 'https:'],
        'media-src' => ["'self'", 'blob:'],
        'connect-src' => ["'self'", 'https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com'],
        'frame-src' => ['https://www.youtube.com', 'https://www.youtube-nocookie.com', 'https://player.vimeo.com'],
        'frame-ancestors' => ["'self'"],
        'base-uri' => ["'self'"],
        'form-action' => ["'self'"],
        'object-src' => ["'none'"],
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if (str_ends_with($request->getHost(), self::PREVIEW_HOST_SUFFIX)) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if ($this->shouldSendContentSecurityPolicy($request)) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }

        return $response;
    }

    private function shouldSendContentSecurityPolicy(Request $request): bool
    {
        return ! app()->isLocal() && ! $request->is(...self::PATHS_WITHOUT_POLICY);
    }

    private function contentSecurityPolicy(): string
    {
        return collect(self::CONTENT_SECURITY_POLICY)
            ->map(fn (array $sources, string $directive): string => $directive.' '.implode(' ', $sources))
            ->implode('; ');
    }
}
