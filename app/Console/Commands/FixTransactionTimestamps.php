<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixTransactionTimestamps extends Command
{
    protected $signature = 'fix:transaction-timestamps';
    protected $description = 'Fix NULL timestamps in transactions table';

    public function handle()
    {
        $count = DB::table('transactions')
            ->whereNull('created_at')
            ->update([
                'created_at' => now(),
                'updated_at' => now()
            ]);

        $this->info("Updated {$count} transaction(s) with timestamps.");
        return 0;
    }
}
