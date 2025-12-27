<?php

namespace Database\Factories;

use App\Models\Festival;
use Illuminate\Database\Eloquent\Factories\Factory;

class FestivalFactory extends Factory
{
    protected $model = Festival::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true) . ' Festival',
            'year' => $this->faker->year(),
        ];
    }
}
