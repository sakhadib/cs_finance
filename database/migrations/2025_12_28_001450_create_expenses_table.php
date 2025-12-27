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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('cost_categories')->onDelete('restrict');
            $table->decimal('amount', 12, 2);
            $table->foreignId('receipt_id')->nullable()->constrained()->onDelete('restrict');
            $table->string('description', 255)->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['event_id', 'category_id']); // Event expenses by category
            $table->index('created_at'); // Expense chronology
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
