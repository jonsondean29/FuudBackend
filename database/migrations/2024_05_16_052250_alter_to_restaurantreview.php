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
        Schema::table('restaurantreview', function (Blueprint $table) {
            $table->string('userName')->after('userid') ;
            $table->enum('is_disabled' ,['0','1'])->after('rating') ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurantreview', function (Blueprint $table) {
            //
        });
    }
};
