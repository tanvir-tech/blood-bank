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
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Who requested blood
            $table->foreignId('blood_type_id')->constrained('blood_types')->onDelete('restrict');
            $table->string('patient_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->integer('age');
            $table->decimal('units_needed', 3, 1);
            
            // Location
            $table->string('division');
            $table->string('district');
            $table->string('upazila');
            $table->string('hospital_name');
            $table->string('hospital_address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Contact
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();
            
            // Status
            $table->enum('status', ['urgent', 'pending', 'fulfilled', 'cancelled'])->default('pending');
            $table->timestamp('needed_by')->nullable();
            $table->text('medical_condition')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('blood_type_id');
            $table->index('status');
            $table->index('division');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
