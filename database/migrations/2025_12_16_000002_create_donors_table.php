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
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('blood_type_id')->constrained('blood_types')->onDelete('restrict');
            
            // Bangladeshi ID information
            $table->string('nid_number')->unique()->nullable(); // National ID
            $table->string('phone_primary')->unique();
            $table->string('phone_secondary')->nullable();
            
            // Location information - Bangladesh specific
            $table->string('division'); // Dhaka, Chittagong, etc.
            $table->string('district');
            $table->string('upazila');
            $table->string('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Health information
            $table->integer('age');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->decimal('weight', 5, 2); // in kg
            $table->text('medical_history')->nullable();
            $table->boolean('has_chronic_disease')->default(false);
            
            // Donor status
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('last_donation_date')->nullable();
            $table->boolean('is_eligible_to_donate')->default(true);
            $table->text('eligibility_reason')->nullable(); // Reason if not eligible
            
            // Donor preferences
            $table->boolean('willing_to_donate')->default(true);
            $table->text('additional_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for search performance
            $table->index('blood_type_id');
            $table->index('status');
            $table->index('division');
            $table->index('district');
            $table->index('is_eligible_to_donate');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
