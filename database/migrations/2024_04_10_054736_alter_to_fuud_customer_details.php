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
            $table->string('cust_bio')->after('cust_password')->nullable(true);
            $table->string('cust_profile_pic')->after('cust_bio')->nullable(true);
            $table->string('cust_city')->after('cust_profile_pic')->nullable(false);
            $table->string('cust_country') ->after('cust_city')->nullable(false);
            $table->string('cust_postal') ->after('cust_country')->nullable(false);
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