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
        Schema::create('event_budget_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained('cost_categories')->onDelete('cascade');
            $table->string('description', 255)->nullable();
            $table->decimal('estimated_cost', 12, 2);
            $table->timestamps();

            // Indexes
            $table->index(['event_id', 'category_id']); // Composite index for category summaries
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_budget_services');
    }
};
