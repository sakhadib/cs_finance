<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Festival;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true) . ' Event',
            'festival_id' => null,
            'event_type' => $this->faker->randomElement(['festival', 'standalone']),
            'start_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+2 months')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['planned', 'approved', 'completed']),
        ];
    }
}
