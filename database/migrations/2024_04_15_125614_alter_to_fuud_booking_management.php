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
            $table->dropColumn('guest_name') ;
            $table->dropColumn('guest_phone') ;
            $table->dropColumn('guest_email') ;
            $table->dropColumn('no_of_guests') ;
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