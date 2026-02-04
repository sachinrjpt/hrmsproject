<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetMaintenancesTable extends Migration
{
    public function up()
    {
        Schema::create('asset_maintenances', function (Blueprint $table) {
            $table->id();
            $table->string('request_id');
            $table->string('asset_type');
            $table->string('asset_id'); // string because value is "UT-tbl-0037"
            $table->string('requested_by');
            $table->date('request_date')->nullable();
            $table->text('issue_description')->nullable();
            $table->string('project_names')->nullable();
            $table->string('budget_items')->nullable();
            $table->string('assigned_technician')->nullable();
            $table->decimal('repair_cost', 10, 2)->nullable();
            $table->text('repair_description')->nullable();
             $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asset_maintenances');
    }
}


