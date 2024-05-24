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
        Schema::table('restaurant_shift_timing', function (Blueprint $table) {

            if (Schema::hasColumn('restaurant_shift_timing', 'schedule_id')) {
                 $table->dropColumn('schedule_id');
            }
           
            $table->unsignedBigInteger('schedule_id') ;
            $table->foreign('schedule_id')->references('id')->on('restaurant_shift_schedule')->onDelete('cascade')->after('time_id');


        });
    }


    public function down(): void
    {
        Schema::table('restaurant_shift_timing', function (Blueprint $table) {
            //
        });
    }
};
