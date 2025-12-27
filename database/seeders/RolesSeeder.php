<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Treasurer',
                'description' => 'Full access to all financial operations including creating transactions, managing budgets, and recording expenses.'
            ],
            [
                'name' => 'Auditor',
                'description' => 'Read-only access to all financial data with ability to view audit logs and generate reports.'
            ],
            [
                'name' => 'Viewer',
                'description' => 'Limited read-only access to view festivals, events, budgets, and basic financial information.'
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }

        $this->command->info('Roles seeded successfully!');
    }
}
