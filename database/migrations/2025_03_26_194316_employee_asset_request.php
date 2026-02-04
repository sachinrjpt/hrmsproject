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
        Schema::create('employee_asset_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('cascade');
            $table->json('asset_type_ids')->nullable(); // Store multiple IDs as JSON
            $table->text('remark')->nullable();
            $table->string('quantity')->nullable();
            $table->enum('status', [
                'requested',       // Employee requests an asset
                'under_review',    // HR is reviewing
                'hr_approved',     // HR approved (awaiting admin confirmation)
                'hr_rejected',     // HR rejected
                'admin_confirmed', // Final approval from Admin
                'admin_rejected'   // Admin rejected
            ])->default('requested');
            $table->timestamps();
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};