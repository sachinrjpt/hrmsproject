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
       Schema::create('return_record', function (Blueprint $table) {
            $table->id();
            $table->text('employee_id')->nullable();
            $table->text('asset_name')->nullable();
            $table->text('department')->nullable();
            $table->text('assign_id')->nullable();
            $table->text('name')->nullable();
            $table->date('date')->nullable();
            $table->text('quantity')->nullable();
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