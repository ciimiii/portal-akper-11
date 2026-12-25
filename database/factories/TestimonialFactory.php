<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quote' => fake()->paragraph(),
            'name' => fake()->name(),
            'role' => 'Alumni • Perawat',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
