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
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('source', ['university', 'sponsor', 'registration']);
            $table->decimal('amount', 12, 2);
            $table->date('received_date');
            $table->string('description', 255)->nullable();
            $table->timestamps();

            // Indexes
            $table->index('source');
            $table->index('received_date');
            $table->index(['event_id', 'source']); // Income by event and source
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
