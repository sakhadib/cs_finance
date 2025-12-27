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
        Schema::table('expenses', function (Blueprint $table) {
            // Link to budget items or services (one or the other, or neither for misc expenses)
            $table->foreignId('budget_item_id')->nullable()->after('event_id')->constrained('event_budget_items')->onDelete('set null');
            $table->foreignId('budget_service_id')->nullable()->after('budget_item_id')->constrained('event_budget_services')->onDelete('set null');
            
            // For item expenses: track actual quantity and unit price
            $table->decimal('actual_quantity', 10, 2)->nullable()->after('amount');
            $table->decimal('actual_unit_price', 12, 2)->nullable()->after('actual_quantity');
            
            // Add index for budget variance reports
            $table->index(['event_id', 'budget_item_id']);
            $table->index(['event_id', 'budget_service_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['budget_item_id']);
            $table->dropForeign(['budget_service_id']);
            $table->dropIndex(['event_id', 'budget_item_id']);
            $table->dropIndex(['event_id', 'budget_service_id']);
            $table->dropColumn(['budget_item_id', 'budget_service_id', 'actual_quantity', 'actual_unit_price']);
        });
    }
};
