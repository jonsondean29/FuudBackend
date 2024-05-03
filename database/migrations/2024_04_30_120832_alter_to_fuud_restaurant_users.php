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
        Schema::table('fuud_restaurant_users', function (Blueprint $table) {
            $table->longText('user_bio')->after('user_password')->default('N/A');
            $table->string('user_profile_pic')->after('user_bio')->default('N/A');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuud_restaurant_users', function (Blueprint $table) {
            //
        });
    }
};