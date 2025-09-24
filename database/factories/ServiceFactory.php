<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Service;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(3),
            'description' => $this->faker->optional(0.7)->paragraphs(2, true),
            'image' => null,
            'published' => $this->faker->boolean(40),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
