<?php

namespace Database\Factories;

use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(rand(4, 8));

        return [
            'title' => $title,
            'description' => $this->faker->paragraphs(rand(3, 6), true),
            'image' => null, // Will be handled by withImage() state
            'published' => $this->faker->boolean(70), // 70% chance published
        ];
    }

    /**
     * Create published news
     */
    public function published(): static
    {
        return $this->state(fn(array $attributes) => [
            'published' => true,
        ]);
    }

    /**
     * Create draft news
     */
    public function draft(): static
    {
        return $this->state(fn(array $attributes) => [
            'published' => false,
        ]);
    }

    /**
     * Create news with image
     */
    public function withImage(): static
    {
        return $this->state(fn(array $attributes) => [
            'image' => 'news/' . $this->faker->uuid() . '.jpg',
        ]);
    }

    /**
     * Create news with specific category/topic
     */
    public function technology(): static
    {
        $techTitles = [
            'Revolutionary AI Breakthrough Changes Everything',
            'New Smartphone Features That Will Blow Your Mind',
            'The Future of Web Development is Here',
            'Quantum Computing Makes Giant Leap Forward',
            'Social Media Platform Introduces Game-Changing Feature',
        ];

        return $this->state(fn(array $attributes) => [
            'title' => $this->faker->randomElement($techTitles),
            'description' => $this->faker->paragraphs(4, true) . ' ' .
                'Technology continues to evolve at an unprecedented pace, bringing innovative solutions to everyday problems.',
        ]);
    }

    /**
     * Create business news
     */
    public function business(): static
    {
        $businessTitles = [
            'Major Company Announces Strategic Partnership',
            'Stock Market Reaches New Heights This Quarter',
            'Startup Raises $50M in Series A Funding',
            'Economic Growth Shows Promising Signs',
            'New Business Regulations Take Effect',
        ];

        return $this->state(fn(array $attributes) => [
            'title' => $this->faker->randomElement($businessTitles),
            'description' => $this->faker->paragraphs(4, true) . ' ' .
                'This development is expected to have significant implications for the business landscape.',
        ]);
    }

    /**
     * Create sports news
     */
    public function sports(): static
    {
        $sportsTitles = [
            'Championship Final Set for This Weekend',
            'Star Player Signs Record-Breaking Contract',
            'Underdog Team Makes Surprising Victory',
            'Olympic Training Facility Opens New Wing',
            'International Tournament Dates Announced',
        ];

        return $this->state(fn(array $attributes) => [
            'title' => $this->faker->randomElement($sportsTitles),
            'description' => $this->faker->paragraphs(3, true) . ' ' .
                'Fans are eagerly anticipating what promises to be an exciting season.',
        ]);
    }

    /**
     * Create breaking news (always published)
     */
    public function breaking(): static
    {
        return $this->state(fn(array $attributes) => [
            'title' => 'BREAKING: ' . $this->faker->sentence(6),
            'published' => true,
            'description' => 'URGENT UPDATE: ' . $this->faker->paragraphs(2, true),
        ]);
    }

    /**
     * Create old news (with past dates)
     */
    public function old(): static
    {
        return $this->state(function (array $attributes) {
            $createdAt = $this->faker->dateTimeBetween('-6 months', '-1 month');
            return [
                'created_at' => $createdAt,
                'updated_at' => $this->faker->dateTimeBetween($createdAt, '-1 week'),
            ];
        });
    }

    /**
     * Create recent news
     */
    public function recent(): static
    {
        return $this->state(function (array $attributes) {
            $createdAt = $this->faker->dateTimeBetween('-1 week', 'now');
            return [
                'created_at' => $createdAt,
                'updated_at' => $this->faker->dateTimeBetween($createdAt, 'now'),
            ];
        });
    }

    /**
     * Create long articles
     */
    public function longArticle(): static
    {
        return $this->state(fn(array $attributes) => [
            'description' => $this->faker->paragraphs(rand(8, 12), true),
        ]);
    }

    /**
     * Create short articles
     */
    public function shortArticle(): static
    {
        return $this->state(fn(array $attributes) => [
            'description' => $this->faker->paragraphs(rand(1, 3), true),
        ]);
    }
}
