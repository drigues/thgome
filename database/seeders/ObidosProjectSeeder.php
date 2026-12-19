<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * The Óbidos case: reworked copy and the images exported from Figma.
 * Run with: php artisan db:seed --class=ObidosProjectSeeder (add --force in production).
 */
class ObidosProjectSeeder extends Seeder
{
    private const SLUG = 'obidos-village-guide';

    private const MEDIA = __DIR__.'/media/obidos';

    public function run(): void
    {
        $project = Project::query()->withTrashed()->firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'Óbidos Guide',
            'excerpt' => 'Óbidos Village Guide is a free iOS, Android and web guide to the medieval village: a 3D flyover, 23 points in walking order, and stories told by five historical characters. Taken from zero to live as a product engineer.',
            'meta_description' => 'How I took a free iOS and Android guide to Óbidos from zero to live: a 3D flyover, 23 points in walking order and five AI-voiced historical narrators.',
            'client' => 'Thr33 Labs',
            'year' => '2026',
            'url' => 'https://obidos.navego.pt',
            'app_store_url' => 'https://apps.apple.com/app/id6842543941',
            'google_play_url' => 'https://play.google.com/store/apps/details?id=pt.navego.obidos',
            'category_id' => Category::query()->where('name', '0→1 Products')->value('id'),
            'image_block_layout' => 'full',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
            'description' => $this->descriptionOne(),
            'description_two' => $this->descriptionTwo(),
        ]);

        $project->exists ? $project->save() : $project->saveQuietly();
        $project->restore();

        $this->replaceMedia($project, 'cover', ['cover.webp']);
        $this->replaceMedia($project, 'thumbnail', ['thumbnail.webp']);
        $this->replaceMedia($project, 'image_block', [
            '03-design-system.webp',
            '04-narrators.webp',
            '05-core-flow.webp',
            '06-one-codebase.webp',
        ]);
    }

    /**
     * @param  list<string>  $files
     */
    private function replaceMedia(Project $project, string $collection, array $files): void
    {
        $project->clearMediaCollection($collection);

        foreach ($files as $file) {
            $project->addMedia(self::MEDIA.'/'.$file)->preservingOriginal()->toMediaCollection($collection);
        }
    }

    private function descriptionOne(): string
    {
        return <<<'HTML'
<h2>Context</h2><p>Óbidos is a UNESCO City of Literature and one of UN Tourism's Best Tourism Villages (2024). Thousands of visitors walk its walls every year, but the information they need is spread across a paper leaflet, the council website and paid apps.</p><h2>The Problem</h2><p>Óbidos is best understood from its walls and through its stories, but it's easy to walk the main street and leave. The help on offer doesn't close that gap: I reviewed the nine audio guides on sale. Most cost €8–12, speak only English and play audio over a flat map. None is free, and none shows the village from above.</p><p>The brief I set myself: a free guide, in Portuguese and English, that shows Óbidos from the sky and lets its people tell the story. Built by one person, shipped to both stores and the web, with no running cost to keep it alive.</p><h2>My Role</h2><p>Product engineer, from zero to live. I owned the research, product scope, UX/UI and design system, built the app with AI-assisted development, wrote and validated the content, and launched it on the App Store and Google Play. A Thr33 Labs product under the Navego brand, still being improved.</p><h2>Process</h2><h3>Research</h3><p>Mapped the competition and built a single source of truth from official sources only: the council and the tourist office.</p><h3>Scope</h3><p>Cut v1.0 down to what could ship fast: the 3D flyover, the 23 points, place pages and useful info. Narration moved to v1.1, the first update after launch.</p><h3>Design</h3><p>A design system named after the village's colours, with day and night themes on Figma variables, iOS 26 Liquid Glass variants, and Atkinson Hyperlegible for legibility outdoors.</p><h3>Build &amp; Ship</h3><p>One Expo codebase for native iOS and Android apps and a responsive web app that installs as a PWA. A 60-ticket backlog across 10 epics, tested on a physical iPhone through TestFlight, with automated store screenshots.</p>
HTML;
    }

    private function descriptionTwo(): string
    {
        return <<<'HTML'
<h2>Key Features</h2><h3>1. Óbidos from the sky</h3><p>A photorealistic 3D flyover with the 23 points pinned on it. The camera stays at 150–300 m, where the 3D model holds up.</p><h3>2. 23 points in walking order</h3><p>The list follows the real route from arrival, with filters for churches, museums and bookshops.</p><h3>3. Five narrators, 18 stories</h3><p>AI oil-style portraits, ElevenLabs voices, synced captions and "as it was" images, in Portuguese and English. Every recreation is labelled as AI.</p><h3>4. Plan the visit</h3><p>Tourist office, getting there, parking and seasonal events, all in one place.</p><h2>Outcome</h2><ul><li>Live on the App Store and Google Play, and on the web as an installable PWA at obidos.navego.pt</li><li>One codebase for iOS, Android and web, in Portuguese and English</li><li>Built to run at €0: the 3D flyover stays within the free tier up to 5,000 flights a month</li><li>Content lives outside the app, so text and photos change without a new store review</li></ul>
HTML;
    }
}
