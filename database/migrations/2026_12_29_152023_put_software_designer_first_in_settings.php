<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Wording that moves to "Software Designer, Product Engineer", the order used on LinkedIn.
     * Only the listed fragment is replaced, so anything else edited in the admin is kept.
     *
     * @var array<string, array{old: string, new: string}>
     */
    private array $wording = [
        'hero_title' => ['old' => 'Product Engineer.', 'new' => 'Software Designer.'],
        'hero_secondary_title' => ['old' => 'Software Designer.', 'new' => 'Product Engineer.'],
        'seo_title_suffix' => ['old' => '— Product Engineer', 'new' => '— Software Designer, Product Engineer'],
        'job_title' => ['old' => 'Product Engineer', 'new' => 'Software Designer, Product Engineer'],
        'site_tagline' => ['old' => 'Product Engineer · Design + Code', 'new' => 'Software Designer, Product Engineer · Design + Code'],
        'site_description' => ['old' => 'Product Engineer with 10+ years', 'new' => 'Software Designer and Product Engineer with 10+ years'],
        'about_text' => ['old' => 'a Product Engineer with 10+ years', 'new' => 'a Software Designer and Product Engineer with 10+ years'],
    ];

    public function up(): void
    {
        foreach ($this->wording as $key => $wording) {
            $this->replaceWording($key, $wording['old'], $wording['new']);
        }
    }

    public function down(): void
    {
        foreach ($this->wording as $key => $wording) {
            $this->replaceWording($key, $wording['new'], $wording['old']);
        }
    }

    private function replaceWording(string $key, string $from, string $to): void
    {
        $value = (string) DB::table('settings')->where('key', $key)->value('value');

        $alreadyReplaced = str_contains($to, $from) && str_contains($value, $to);

        if (! str_contains($value, $from) || $alreadyReplaced) {
            return;
        }

        DB::table('settings')->where('key', $key)->update([
            'value' => str_replace($from, $to, $value),
            'updated_at' => now(),
        ]);
    }
};
