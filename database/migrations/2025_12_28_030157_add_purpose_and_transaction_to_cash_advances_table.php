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
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->text('purpose')->nullable()->after('amount_given');
            $table->foreignId('transaction_id')->nullable()->after('settled')->constrained()->onDelete('set null');
            $table->index('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropColumn(['purpose', 'transaction_id']);
        });
    }
};
