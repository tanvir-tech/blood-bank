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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->onDelete('cascade');
            $table->foreignId('blood_type_id')->constrained('blood_types')->onDelete('restrict');
            $table->timestamp('donation_date');
            $table->decimal('units_donated', 3, 1); // in units (typically 1 unit = 450ml)
            $table->enum('status', ['completed', 'cancelled', 'pending'])->default('completed');
            $table->text('notes')->nullable();
            $table->string('collection_location')->nullable();
            $table->timestamps();
            
            $table->index('donor_id');
            $table->index('donation_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
