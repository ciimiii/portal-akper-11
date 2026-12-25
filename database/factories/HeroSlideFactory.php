<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HeroSlide> */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(),
            'image_path' => fake()->randomElement(['images/hero_kampus.jpg', 'images/hero_praktik.jpg']),
            'caption_title' => fake()->sentence(4),
            'caption_sub' => fake()->sentence(5),
            'caption_badge' => 'Info Kampus',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
