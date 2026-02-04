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
        Schema::create('employee_asset_request_modifications', function (Blueprint $table) {
    $table->id();
    $table->string('emp_request_id')->nullable();
    $table->unsignedBigInteger('employee_id')->nullable();

    $table->json('asset_type_ids')->nullable();
    $table->text('remark')->nullable();
    $table->string('quantity')->nullable();
    $table->string('status')->default('Modified');
    $table->string('modified_by')->nullable();
    $table->timestamps();

    // Foreign Key Constraint
    $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_asset_request_modifications');
    }
};
