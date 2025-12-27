<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\CostCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'category_id' => CostCategory::inRandomOrder()->first()?->id ?? CostCategory::factory(),
            'name' => $this->faker->words(2, true),
            'unit' => $this->faker->randomElement(['piece', 'kg', 'liter', 'box', 'set']),
            'estimated_unit_price' => $this->faker->randomFloat(2, 10, 1000),
        ];
    }
}
