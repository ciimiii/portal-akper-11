<?php

namespace Database\Factories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** @extends Factory<Training> */
class TrainingFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->words(4, true);
        $start = Carbon::today()->addDays(fake()->numberBetween(30, 180));
        $end = $start->copy()->addDays(fake()->numberBetween(2, 5));
        $deadline = $start->copy()->subDays(fake()->numberBetween(7, 14));

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'type' => fake()->randomElement([Training::TYPE_PELATIHAN, Training::TYPE_SERTIFIKASI]),
            'description' => fake()->paragraph(),
            'organizer' => 'Akper Banua Sehat',
            'location' => fake()->randomElement(['Kampus Banua Sehat', 'Lab Mini Hospital', 'Aula Utama']),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'registration_deadline' => $deadline->toDateString(),
            'quota' => fake()->numberBetween(10, 50),
            'fee' => fake()->numberBetween(50, 300) * 10000,
            'certificate_name' => 'Sertifikat Pelatihan',
            'contact' => 'pelatihan@banuasehat.ac.id',
            'image_path' => 'images/pelatihan_btcls.jpg',
            'is_published' => true,
        ];
    }

    public function upcoming(): static
    {
        return $this->state(function (array $attributes): array {
            $start = Carbon::today()->addDays(fake()->numberBetween(20, 120));

            return [
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addDays(3)->toDateString(),
                'registration_deadline' => $start->copy()->subDays(7)->toDateString(),
                'is_published' => true,
            ];
        });
    }

    public function ongoing(): static
    {
        return $this->state(function (array $attributes): array {
            $start = Carbon::today()->subDays(2);

            return [
                'start_date' => $start->toDateString(),
                'end_date' => Carbon::today()->addDays(2)->toDateString(),
                'registration_deadline' => $start->copy()->subDays(7)->toDateString(),
                'is_published' => true,
            ];
        });
    }

    public function completed(): static
    {
        return $this->state(function (array $attributes): array {
            $start = Carbon::today()->subMonths(2);

            return [
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addDays(3)->toDateString(),
                'registration_deadline' => $start->copy()->subDays(7)->toDateString(),
                'is_published' => true,
            ];
        });
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
