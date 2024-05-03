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
            $table->date('booked_date')->after('bussiness_hour_time')->default(date('Y-m-d')); ;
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