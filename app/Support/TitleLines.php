<?php

namespace App\Support;

/**
 * Splits a title written in the admin with <br> into the plain text lines x-split-title expects.
 */
class TitleLines
{
    /**
     * @return list<string>
     */
    public static function fromHtml(string $html): array
    {
        return collect(preg_split('/<br\s*\/?>/i', $html) ?: [])
            ->map(fn (string $line): string => trim(html_entity_decode(strip_tags($line), ENT_QUOTES | ENT_HTML5)))
            ->filter()
            ->values()
            ->all();
    }
}
