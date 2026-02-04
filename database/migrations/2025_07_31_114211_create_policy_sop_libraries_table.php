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
        Schema::create('policy_sop_libraries', function (Blueprint $table) {
            $table->id();
            $table->string('document_title');
            $table->text('description')->nullable();
            $table->string('file_path'); // To store the path of the uploaded file
            $table->string('document_language'); // Dropdown: English / Gujarati / Hindi / Other
            $table->string('category'); // Dropdown: Organizational Policies / Operational SOPs
            $table->string('version')->nullable();
            $table->timestamp('upload_date')->useCurrent(); // Auto timestamp
            $table->string('status'); // Radio: Draft / Published
            $table->unsignedBigInteger('uploaded_by'); // Auto: logged-in Admin’s name (store ID)
            $table->foreign('uploaded_by')->references('id')->on('employees'); // Assuming 'employees' is your employee table
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policy_sop_libraries');
    }
};