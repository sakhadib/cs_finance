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
        Schema::create('event_budget_item_person_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_budget_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('event_person_type_id')->constrained()->onDelete('cascade');
            $table->decimal('quantity_per_person', 10, 2)->default(1.00);
            $table->timestamps();

            // Indexes
            $table->index(['event_budget_item_id', 'event_person_type_id'], 'budget_item_person_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_budget_item_person_mappings');
    }
};
