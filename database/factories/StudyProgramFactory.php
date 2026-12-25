<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StudyProgram> */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'icon' => fake()->randomElement(['school', 'verified', 'medical_services']),
            'badge' => 'Akreditasi Baik Sekali',
            'badge_style' => 'success',
            'description' => fake()->paragraph(),
            'meta' => ['Durasi: 3 Tahun', 'Gelar: A.Md.Kep.'],
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
