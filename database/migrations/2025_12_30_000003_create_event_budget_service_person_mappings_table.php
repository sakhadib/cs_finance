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
        Schema::create('event_budget_service_person_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_budget_service_id')->constrained('event_budget_services', 'id', 'ebs_person_fk')->onDelete('cascade');
            $table->foreignId('event_person_type_id')->constrained('event_person_types', 'id', 'ept_person_fk')->onDelete('cascade');
            $table->decimal('cost_per_person', 12, 2)->default(0.00);
            $table->timestamps();

            // Indexes
            $table->index(['event_budget_service_id', 'event_person_type_id'], 'budget_service_person_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_budget_service_person_mappings');
    }
};
