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
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action', 100)->nullable();
            $table->string('entity', 100)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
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
