<?php

namespace Database\Factories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Training>
 */
class TrainingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Training::class;

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+1 month');
        $endDate = (clone $startDate)->modify('+'.rand(2,10).' days');

        return [
            'name' => $this->faker->sentence(3),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'description' => $this->faker->paragraphs(rand(2, 4), true),
            'certificate_template' => null, // default kosong
        ];
    }

    /**
     * Training dengan sertifikat template
     */
    public function withCertificate(): static
    {
        return $this->state(fn(array $attributes) => [
            'certificate_template' => 'certificates/' . $this->faker->uuid() . '.pdf',
        ]);
    }

    /**
     * Training singkat (1-3 hari)
     */
    public function short(): static
    {
        $startDate = $this->faker->dateTimeBetween('now', '+1 month');
        $endDate = (clone $startDate)->modify('+'.rand(1,3).' days');

        return $this->state(fn(array $attributes) => [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);
    }

    /**
     * Training panjang (lebih dari 2 minggu)
     */
    public function long(): static
    {
        $startDate = $this->faker->dateTimeBetween('now', '+1 month');
        $endDate = (clone $startDate)->modify('+'.rand(14,30).' days');

        return $this->state(fn(array $attributes) => [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);
    }

    /**
     * Training lama (sudah lewat)
     */
    public function past(): static
    {
        $startDate = $this->faker->dateTimeBetween('-3 months', '-1 month');
        $endDate = (clone $startDate)->modify('+'.rand(3,10).' days');

        return $this->state(fn(array $attributes) => [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);
    }

    /**
     * Training yang akan datang (upcoming)
     */
    public function upcoming(): static
    {
        $startDate = $this->faker->dateTimeBetween('+1 week', '+2 months');
        $endDate = (clone $startDate)->modify('+'.rand(3,7).' days');

        return $this->state(fn(array $attributes) => [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);
    }
}
