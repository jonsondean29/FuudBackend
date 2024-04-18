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
        Schema::table('fuud_customer_details', function (Blueprint $table) {
            $table->string('cust_country')->nullable(true)->Default('N/A')->change() ;
            $table->string('cust_city')->nullable(true)->Default('N/A') ->change() ;
            $table->string('cust_postal')->nullable(true)->Default('N/A') ->change() ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuud_customer_details', function (Blueprint $table) {
            //
        });
    }
};