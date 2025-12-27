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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // WHO
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            // WHAT
            $table->string('action', 50); // created, updated, deleted, posted, approved, etc.
            $table->string('entity', 100); // Model name (e.g., Transaction, Expense, Event)
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable(); // Previous state before change
            $table->json('new_values')->nullable(); // New state after change
            $table->text('description')->nullable(); // Human-readable description
            
            // WHEN
            $table->timestamps();

            // Indexes
            $table->index('action');
            $table->index(['entity', 'entity_id']); // Find logs for specific entity
            $table->index('created_at'); // Chronological audit trail
            $table->index(['user_id', 'created_at']); // User activity timeline
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
