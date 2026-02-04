<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignAssetTable extends Migration
{
    public function up()
    {
        Schema::create('assign_asset', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('asset_type_id');
            $table->text('asset_id')->nullable();
            $table->text('remarks')->nullable();
            $table->enum('status', ['assigned'])->default('assigned');
            $table->timestamp('assign_date')->useCurrent(); 
            $table->text('assigned_by')->nullable();
            $table->text('acknowledgement_submitted_by')->nullable();
           $table->string('return_reason')->nullable();
         $table->timestamp('returned_at')->nullable();
            // Foreign Keys (optional)
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('request_id')->references('id')->on('employee_asset_requests')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('assign_asset');
    }
}
