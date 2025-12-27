<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // Assign Treasurer role (highest permission)
        $treasurerRole = Role::where('name', 'Treasurer')->first();
        
        if ($treasurerRole) {
            $admin->roles()->syncWithoutDetaching([$treasurerRole->id]);
            $this->command->info('Admin user created with Treasurer role!');
        } else {
            $this->command->warn('Treasurer role not found. Please run RolesSeeder first.');
        }

        $this->command->info('Email: admin@admin.com');
        $this->command->info('Password: password');
    }
}
