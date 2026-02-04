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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
                $table->unsignedBigInteger('user_id');
                $table->dateTime('check_in')->nullable();
                $table->dateTime('check_out')->nullable();
                $table->text('remark')->nullable();
                $table->string('from_check_in')->nullable();
                $table->string('from_check_out')->nullable();
                $table->enum('status', ['present', 'absent', 'half-day'])->default('absent');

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