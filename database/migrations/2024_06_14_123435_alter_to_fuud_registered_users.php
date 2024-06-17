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
        Schema::table('fuud_registered_users', function (Blueprint $table) {
            $table->integer('country_id')->after('no_of_guests');
            $table->string('country')->after('country_id');
            $table->string('state')->after('country');
            $table->string('city')->after('state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuud_registered_users', function (Blueprint $table) {
            //
        });
    }
};
