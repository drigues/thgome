<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->words(3, true),
            'excerpt' => fake()->sentence(),
            'client' => fake()->company(),
            'year' => (string) fake()->numberBetween(2015, 2026),
            'image_block_layout' => 'grid-2',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function withStoreLinks(): static
    {
        return $this->state(fn (): array => [
            'app_store_url' => 'https://apps.apple.com/app/id1234567890',
            'google_play_url' => 'https://play.google.com/store/apps/details?id=pt.navego.obidos',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
