<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Example of setting the 'year' column as nullable
public function up()
{
    Schema::table('holidays', function (Blueprint $table) {
        $table->year('year')->nullable()->change(); // Allow null value for year
    });
}

public function down()
{
    Schema::table('holidays', function (Blueprint $table) {
        $table->year('year')->default(0)->change(); // Revert to default value if needed
    });
}

};
