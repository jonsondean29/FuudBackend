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
            $table->string('booking_unique_id')->after('user_id')->default('N/A') ;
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