<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * The FeedForward case, with the 2K and Avios proposals from Mindera as resources.
 * Run with: php artisan db:seed --class=FeedForwardProjectSeeder (add --force in production).
 */
class FeedForwardProjectSeeder extends Seeder
{
    private const SLUG = 'feedforward-google-meet';

    private const MEDIA = __DIR__.'/media/feedforward';

    public function run(): void
    {
        $project = Project::query()->withTrashed()->firstOrNew(['slug' => self::SLUG]);

        $project->fill([
            'title' => 'FeedForward',
            'excerpt' => 'A Google Meet add-on that turns peer feedback into a short, guided ritual. Designed at Mindera, from code tokens to a design system and 81 screens in light and dark.',
            'meta_title' => 'FeedForward, a Google Meet add-on · Case study · Thiago Rodrigues',
            'meta_description' => 'How I designed FeedForward at Mindera: a peer-feedback ritual inside Google Meet, with an Atomic Design system, 81 screens in light and dark, and a dev handoff.',
            'client' => 'Mindera',
            'year' => '2026',
            'url' => null,
            'app_store_url' => null,
            'google_play_url' => null,
            'category_id' => Category::query()->where('name', 'Design Systems')->value('id'),
            'image_block_layout' => 'full',
            'video_embeds' => [],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
            'description' => $this->descriptionOne(),
            'description_two' => $this->descriptionTwo(),
        ]);

        $project->exists ? $project->save() : $project->saveQuietly();
        $project->restore();

        $this->replaceMedia($project, 'cover', ['feedforward-01-cover.webp']);
        $this->replaceMedia($project, 'thumbnail', ['feedforward-01-cover.webp']);
        $this->replaceMedia($project, 'image_block', [
            'feedforward-02-flow.webp',
            'feedforward-03-scale.webp',
            'feedforward-04-light-dark.webp',
            'feedforward-05-design-system.webp',
        ]);
        $this->replaceMedia($project, 'gallery', [
            '2k-01-skins.webp',
            'avios-02-find-a-reward.webp',
            'avios-03-goal-set.webp',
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
<h2>Context</h2><p>FeedForward is an internal Mindera project: a gamified peer-feedback ritual that runs as a Google Meet add-on. A host sets up the session, participants join from the same call, and the app drives the turn order and the phases.</p><h2>The Problem</h2><p>FeedForward started in code. The first screens came straight from the code tokens, and everything had to fit a narrow side panel, because the large area stays the Meet camera feed. The job was to improve usability, UX and visual design without breaking what dev had already built.</p><h2>My Role</h2><p>Product Designer. I owned the design system, the app shell, every flow and state, and the handoff to dev: one design spec kept in sync with the dev OpenSpec, plus a shared Design ↔ Dev tracker for decisions and open points.</p><h2>Process</h2><h3>Start from code</h3><p>Rebuilt the code tokens as a Figma design system (DS v1), with Figma as the source of truth for token values and Roboto Flex for type. Built with Atomic Design: tokens, then atoms, molecules and organisms, then screens. The screens use 96 components with 390 variants, 52 icons and 51 colour tokens, each with a light and a dark value.</p><h3>App shell</h3><p>Agreed a fixed 320 × 700 panel with the dev team, one Header / Content / Footer pattern, and standards for dialogs, sheets, snackbars and menus.</p><h3>Flows and states</h3><p>Onboarding, create session, live session, participant, mini game and global overlays, each in light and dark, with loading, error, empty and reconnecting states.</p><h3>Handoff</h3><p>"Ready for dev" pages with notes on every screen, synced with the OpenSpec in the repository, and one tracker for what is still open.</p>
HTML;
    }

    private function descriptionTwo(): string
    {
        return <<<'HTML'
<h2>Key Features</h2><h3>1. Peer feedback, turn by turn</h3><p>Intro, motto, feedback and wrap-up. The panel shows who is speaking, who is next and how much time is left, with prompt cards from easy to hard.</p><h3>2. Set up in six steps</h3><p>Pick a deck, choose the cards, confirm who takes part, set the time, review, then wait for the room to be ready.</p><h3>3. A mini game while you wait</h3><p>Quick Race fills the waiting room and the gaps between turns, with a result screen and a leaderboard.</p><h3>4. Light and dark</h3><p>Meet runs dark for most people, so every screen exists in both themes.</p><h2>Impact</h2><ul><li>81 screens for the first deck, each in light and dark, marked ready for dev (v1, November 2026)</li><li>LoopGain, the first deck, ships; the Quick Race mini game is built</li><li>HealthCheck, a second deck for card-based consensus voting, designed and ready for dev</li><li>One design spec synced with the dev OpenSpec, so design and dev decide from the same facts</li></ul><h2>Other work at Mindera</h2><h3>2K Games: one landing-page system (proposal)</h3><p>I reviewed five 2K game sites and found one platform behind them: the same build, asset library and page skeleton. I turned that into a Figma system: a Theme variable collection with one mode per game, a Layout collection for desktop and mobile, and section components with two or three styles each. Mafia II was assembled from it and built as a <a href="/prototypes/mafia-landing/">live prototype</a>.</p><h3>Avios: goals that make small earns count (design challenge)</h3><p>From the brief: 60% of members only collect Avios through a credit card, and 80% only redeem them on flights. Part 1 planned the discovery with Product, Research, Data and Tech. Part 2 designed a goal flow: the app suggests a reward the balance can reach, shows every way to get there, and starts progress at 7% instead of zero. Each choice is tied to an assumption and a test: a fake door, a prototype test and an A/B test.</p>
HTML;
    }
}
