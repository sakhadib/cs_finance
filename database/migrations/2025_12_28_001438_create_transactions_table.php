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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255)->nullable();
            $table->foreignId('event_id')->nullable()->constrained()->onDelete('set null');
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('posted_by')->constrained('users')->onDelete('restrict');
            $table->enum('status', ['draft', 'posted'])->default('draft');
            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('created_at');
            $table->index(['reference_type', 'reference_id']); // Polymorphic relationship index
            $table->index(['event_id', 'status']); // Event transactions by status
            $table->index(['status', 'created_at']); // Recent posted transactions
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
