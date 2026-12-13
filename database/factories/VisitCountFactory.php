<?php

namespace Database\Factories;

use App\Models\VisitCount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitCount>
 */
class VisitCountFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => now(config('site.timezone'))->toDateString(),
            'source' => 'Direct',
            'campaign' => '',
            'device' => 'Mobile',
            'page' => '/',
            'visits' => fake()->numberBetween(1, 40),
        ];
    }
}
