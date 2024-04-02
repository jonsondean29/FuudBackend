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
        Schema::create('fuud_customer_details', function (Blueprint $table) {
            $table->bigIncrements('cust_id');
            $table->string('cust_first_name', 100) ; 
            $table->string('cust_last_name', 100) ; 
            $table->string('cust_email_id')->unique()->nullable(false);
            $table->string('cust_phone_no', 100) ; 
            $table->string('cust_password', 100) ;
            $table->integer('deleted') ;
            $table->timestamp('added_on')->useCurrent();
            $table->timestamps();
            $table->softDeletes() ;
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_customer_details');
    }
};