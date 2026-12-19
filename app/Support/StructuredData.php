<?php

namespace App\Support;

use App\Models\Project;
use App\Models\Setting;

/**
 * Schema.org JSON-LD for the public pages, rendered by the app layout with @json.
 */
class StructuredData
{
    private const SOCIAL_PROFILE_KEYS = [
        'social_linkedin', 'social_github', 'social_behance', 'social_dribbble', 'social_instagram',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function forHome(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                self::person() + ['sameAs' => self::socialProfiles()],
                [
                    '@type' => 'WebSite',
                    'name' => PageTitle::brand(),
                    'url' => url('/'),
                    'inLanguage' => 'en',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function forProject(Project $project): array
    {
        $cover = $project->getFirstMediaUrl('cover');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->title,
            'url' => route('project', $project),
            'description' => $project->meta_description ?: $project->excerpt,
            'dateCreated' => $project->year ? (string) $project->year : null,
            'image' => $cover ?: null,
            'author' => self::person(),
        ], fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * @return array{'@type': string, name: string, jobTitle: string, url: string}
     */
    private static function person(): array
    {
        return [
            '@type' => 'Person',
            'name' => PageTitle::siteName(),
            'jobTitle' => PageTitle::jobTitle(),
            'url' => url('/'),
        ];
    }

    /**
     * @return list<string>
     */
    private static function socialProfiles(): array
    {
        return collect(self::SOCIAL_PROFILE_KEYS)
            ->map(fn (string $key): mixed => Setting::get($key))
            ->filter(fn (mixed $url): bool => is_string($url) && filter_var($url, FILTER_VALIDATE_URL) !== false)
            ->values()
            ->all();
    }
}
