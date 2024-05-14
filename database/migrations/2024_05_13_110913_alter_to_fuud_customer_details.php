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
            $table->string('device_token')->after('super_admin_id')->nullable(true) ;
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
