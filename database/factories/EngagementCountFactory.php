<?php

namespace Database\Factories;

use App\Models\EngagementCount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EngagementCount>
 */
class EngagementCountFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => now(config('site.timezone'))->toDateString(),
            'metric' => 'scroll',
            'step' => '25',
            'visits' => fake()->numberBetween(1, 40),
        ];
    }
}
