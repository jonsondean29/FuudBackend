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
        Schema::table('restaurant_tables_occupied_status', function (Blueprint $table) {
            $table->integer('free_space')->after('table_id') ;
            $table->integer('total_space')->after('free_space') ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_tables_occupied_status', function (Blueprint $table) {
            //
        });
    }
};
