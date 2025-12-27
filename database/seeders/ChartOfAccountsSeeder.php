<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;

class ChartOfAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            // ASSETS
            ['code' => '1000', 'name' => 'Cash', 'type' => 'asset'],
            ['code' => '1010', 'name' => 'Bank Account', 'type' => 'asset'],
            ['code' => '1100', 'name' => 'Advance to Members', 'type' => 'asset'],

            // LIABILITIES
            ['code' => '2000', 'name' => 'Accounts Payable', 'type' => 'liability'],

            // INCOME
            ['code' => '4000', 'name' => 'University Grant Income', 'type' => 'income'],
            ['code' => '4010', 'name' => 'Sponsorship Income', 'type' => 'income'],
            ['code' => '4020', 'name' => 'Event Registration Income', 'type' => 'income'],

            // EXPENSES
            ['code' => '5000', 'name' => 'Event Expenses (General)', 'type' => 'expense'],
            ['code' => '5010', 'name' => 'Food & Refreshments Expense', 'type' => 'expense'],
            ['code' => '5020', 'name' => 'Printing & Media Expense', 'type' => 'expense'],
            ['code' => '5030', 'name' => 'Logistics & Transport Expense', 'type' => 'expense'],
            ['code' => '5040', 'name' => 'Technical Services Expense', 'type' => 'expense'],
            ['code' => '5050', 'name' => 'Accommodation Expense', 'type' => 'expense'],
            ['code' => '5060', 'name' => 'Prize & Honorarium Expense', 'type' => 'expense'],
            ['code' => '5090', 'name' => 'Miscellaneous Event Expense', 'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            Account::updateOrCreate(
                ['code' => $account['code']],
                $account
            );
        }

        $this->command->info('Chart of Accounts seeded successfully!');
    }
}
