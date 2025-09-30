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
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            // This links each document to a prequalification application
            $table->foreignId('prequalification_application_id')
                  ->constrained('prequalification_applications')
                  ->onDelete('cascade');
            $table->string('document_type'); // e.g., 'Business Registration Certificate'
            $table->string('file_name'); // The original name of the file
            $table->string('path'); // The path where the file is stored
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};