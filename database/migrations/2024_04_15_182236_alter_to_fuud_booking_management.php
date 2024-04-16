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
        Schema::table('fuud_booking_management', function (Blueprint $table) {
            $table->string('user_id')->after('id');
            $table->string('bussiness_hour_day')->after('table_id');
            $table->string('bussiness_hour_time')->after('bussiness_hour_day');
            $table->dropColumn('rest_id');
         
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuud_booking_management', function (Blueprint $table) {
            //
        });
    }
};