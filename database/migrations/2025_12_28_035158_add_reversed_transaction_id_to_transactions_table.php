<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Add nullable FK to link reversal transaction to original transaction
            $table->foreignId('reversed_transaction_id')
                ->nullable()
                ->after('reference_id')
                ->constrained('transactions')
                ->onDelete('set null');
            
            // Index for querying reversals
            $table->index('reversed_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['reversed_transaction_id']);
            $table->dropIndex(['reversed_transaction_id']);
            $table->dropColumn('reversed_transaction_id');
        });
    }
};
