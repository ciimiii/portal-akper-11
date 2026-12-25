<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Page> */
class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'key' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'title' => $title,
            'content' => fake()->paragraphs(2, true),
            'meta' => null,
            'is_published' => true,
        ];
    }
}
