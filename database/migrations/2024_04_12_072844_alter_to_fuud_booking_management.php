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
            $table->integer('no_of_guests')->after('guest_email')->default(0) ;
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