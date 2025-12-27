<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CostCategory;

class CostCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'General Expense',
            'Venue & Logistics',
            'Food & Beverage',
            'Entertainment & Speakers',
            'Marketing & Promotion',
            'Printing & Stationery',
            'Prizes & Giveaways',
            'Technology & Equipment',
            'Staff & Volunteer Costs',
            'Miscellaneous',
        ];

        foreach ($categories as $name) {
            CostCategory::firstOrCreate(['name' => $name]);
        }

        $this->command->info('Cost categories seeded successfully!');
    }
}
