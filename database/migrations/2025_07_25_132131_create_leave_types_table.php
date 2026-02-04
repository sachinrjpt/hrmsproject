<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('leave_types', function (Blueprint $table) {
        $table->id(); // leave_type_id
        $table->string('leave_name');
        $table->string('short_code')->unique();
        $table->boolean('expires_annually')->default(false);
        $table->boolean('carry_forward_allowed')->default(false);
        // $table->string('applicable_categories')->nullable(); 
        $table->json('applicable_categories')->nullable(); 
        $table->enum('gender_applicability', ['All', 'Male', 'Female', 'Others'])->default('All');
        $table->boolean('sandwich_rule_applicable')->default(false);
        $table->boolean('usable_during_notice_period')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
