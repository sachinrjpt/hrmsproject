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
        Schema::create('leave_entitlements', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('leave_type_id');
        $table->string('employee_category');
        $table->string('tenure_band'); // e.g., <3 years, ≥3 years
        $table->integer('annual_entitlement');
        $table->integer('max_carry_forward_days')->default(0);
        $table->timestamps();
    
        $table->foreign('leave_type_id')->references('id')->on('leave_types')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_entitlements');
    }
};
