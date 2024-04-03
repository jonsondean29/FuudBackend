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
        Schema::table('fuud_cust_otp', function (Blueprint $table) {
            $table->enum('cust_is_otp_verified', ['0', '1' ])->change()->default(0);
            $table->enum('deleted', ['0', '1' ])->change()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuud_cust_otp', function (Blueprint $table) {
            //
        });
    }
};