<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            
            // Section 1: Identification & Classification
            $table->string('title');
            $table->string('category')->nullable();
            $table->year('year_developed')->nullable();
            
            // Section 2: Details & Documentation
            $table->text('description')->nullable();
            $table->string('drive_link', 500)->nullable();
            $table->string('document_file')->nullable();
            
            // Section 3: Status & Research
            $table->string('status', 100)->nullable();
            
            // Section 4: Personnel & Ownership
            $table->string('college_unit')->nullable();
            $table->string('owner')->nullable();
            
            // Section 5: Commercialization & Transfer
            $table->string('transfer_plan', 100)->nullable();
            $table->string('adopters', 100)->nullable();
            $table->text('transfer_status')->nullable();
            $table->string('ip_type', 100)->nullable();
            $table->string('ip_status', 100)->nullable();
            $table->string('registration_no', 100)->nullable();
            $table->text('commercialization_status')->nullable();
            
            // User who created this (if you have authentication)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};