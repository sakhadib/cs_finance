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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 100)->nullable();
            $table->string('vendor', 150)->nullable();
            $table->date('receipt_date')->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->string('file_path', 255)->nullable();
            $table->timestamps();

            // Indexes
            $table->index('receipt_number');
            $table->index('receipt_date');
            $table->index('vendor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
