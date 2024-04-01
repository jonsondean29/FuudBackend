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
        Schema::create('fuud_cust_otp', function (Blueprint $table) {
            $table->bigIncrements('otp_id');
            $table->integer('cust_id') ;
            $table->string('cust_otp_no') ;
            $table->string('cust_otp_expiration_time') ;
            $table->string('cust_is_otp_verified') ;
            $table->string('deleted') ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_cust_otp');
    }
};