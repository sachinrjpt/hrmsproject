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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->text('asset_id')->nullable();
            $table->text('asset_name')->nullable();
            $table->file('barcode')->nullable();
            $table->text('asset_details')->nullable();
            $table->date('purchase_date')->nullable();
            $table->text('puchase_cost')->nullable();
            $table->text('vendor')->nullable();
            $table->text('project_name')->nullable();
            $table->text('project_code')->nullable();
            $table->text('project_activity')->nullable();
            $table->text('voucher_number')->nullable();
            $table->text('voucher_date')->nullable();
            $table->text('condition_before_disposal')->nullable();
            $table->string('supporting_documents')->nullable();
            $table->text('reason_for_disposal')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->nullable(); // e.g., 'active', 'requested', 'disposed'
            // $table->enum('status', ['Y','N']);
            $table->timestamps();
             $table->timestamp('disposal_requested_at')->nullable();
             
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