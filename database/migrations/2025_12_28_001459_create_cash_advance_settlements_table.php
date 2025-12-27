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
        Schema::create('cash_advance_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_advance_id')->constrained()->onDelete('cascade');
            $table->decimal('actual_spent', 12, 2);
            $table->decimal('returned_amount', 12, 2);
            $table->date('settlement_date');
            $table->timestamps();

            // Indexes
            $table->index('settlement_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_advance_settlements');
    }
};
