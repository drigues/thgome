<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The MindTools case said 24 million; the CV and the about page say 2M+, the correct figure.
     * Only the listed fragment is replaced, so anything else edited in the admin is kept.
     *
     * @var array<string, array{old: string, new: string}>
     */
    private array $wording = [
        'excerpt' => ['old' => '24M-user learning platform', 'new' => '2M+ user learning platform'],
        'description' => ['old' => '24 million professionals', 'new' => '2 million+ professionals'],
    ];

    public function up(): void
    {
        foreach ($this->wording as $column => $wording) {
            $this->replaceWording($column, $wording['old'], $wording['new']);
        }
    }

    public function down(): void
    {
        foreach ($this->wording as $column => $wording) {
            $this->replaceWording($column, $wording['new'], $wording['old']);
        }
    }

    private function replaceWording(string $column, string $from, string $to): void
    {
        $value = (string) DB::table('projects')->where('slug', 'mindtools')->value($column);

        if (! str_contains($value, $from)) {
            return;
        }

        DB::table('projects')->where('slug', 'mindtools')->update([
            $column => str_replace($from, $to, $value),
            'updated_at' => now(),
        ]);
    }
};
