<?php

namespace App\Support;

use App\Models\Setting;

/**
 * The one place that builds the document title: "Work · Thiago Rodrigues — Software Designer, Product Engineer"
 * on inner pages, and the name and role alone on the home page.
 */
class PageTitle
{
    public const DEFAULT_JOB_TITLE = 'Software Designer, Product Engineer';

    public static function siteName(): string
    {
        return (string) Setting::get('site_name', 'Thiago Rodrigues');
    }

    public static function jobTitle(): string
    {
        return (string) (Setting::get('job_title') ?: self::DEFAULT_JOB_TITLE);
    }

    public static function brand(): string
    {
        return self::siteName().' — '.self::jobTitle();
    }

    public static function for(?string $page = null): string
    {
        $page = trim((string) $page);

        return $page === '' ? self::brand() : $page.' · '.self::brand();
    }
}
