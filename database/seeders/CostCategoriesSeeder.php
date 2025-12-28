<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CostCategory;

class CostCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Audio & Electronics',
            'Awards & Recognition',
            'Catering & Food Service',
            'Cleaning & Maintenance',
            'Clothing & Apparel',
            'Craft Supplies',
            'Electronics & Accessories',
            'Event Decoration',
            'Furniture & Seating',
            'Games & Recreation',
            'Hygiene & Sanitation',
            'Marketing & Branding',
            'Outdoor & Camping',
            'Paint & Art Supplies',
            'Personal Accessories',
            'Personal Care',
            'Photography & Media',
            'Safety & First Aid',
            'Sports Equipment',
            'Stationery & Office',
            'Tailoring & Textiles',
            'Travel & Comfort',
        ];

        foreach ($categories as $name) {
            CostCategory::firstOrCreate(['name' => $name]);
        }

        $this->command->info('Cost categories seeded successfully!');
    }
}
