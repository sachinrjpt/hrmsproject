<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompensatoryLeaveRequestsTable extends Migration
{
   public function up()
{
    Schema::create('compensatory_leave_requests', function (Blueprint $table) {
    $table->id('id');
    $table->unsignedBigInteger('employee_id');
    $table->date('date');
    $table->string('check_in');
    $table->string('check_out');
    $table->decimal('duration', 2, 1);
    $table->string('status')->default('Pending');
    $table->string('reporting_supervisor')->nullable();
    $table->timestamp('approved_at')->nullable()->after('status');
    $table->timestamp('rejected_at')->nullable()->after('approved_at');
    $table->timestamps();
    $table->text('reason')->nullable()->after('duration');
});
}

    public function down()
    // {
        // Schema::dropIfExists('compensatory_leave_requests');
        {
        Schema::table('compensatory_leave_requests', function (Blueprint $table) {
            $table->dropColumn(['approved_at', 'rejected_at']);
             $table->dropColumn('reason');
        });
    }
}

