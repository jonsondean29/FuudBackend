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
        Schema::table('restaurantmenu', function (Blueprint $table) {
            $table->string('file_type')->after('restroid')->nullable(true) ;
            $table->string('pdffile')->after('file_type')->nullable(true) ;
            $table->timestamps() ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurantmenu', function (Blueprint $table) {
            //
        });
    }
};
