<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SiteLink> */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => fake()->words(3, true),
            'href' => '#',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
