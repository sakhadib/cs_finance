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
        Schema::create('cash_advances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('recipient_name', 150);
            $table->decimal('amount_given', 12, 2);
            $table->date('given_date');
            $table->boolean('settled')->default(false);
            $table->timestamps();

            // Indexes
            $table->index('settled'); // Find unsettled advances
            $table->index('given_date');
            $table->index(['event_id', 'settled']); // Unsettled advances by event
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_advances');
    }
};
