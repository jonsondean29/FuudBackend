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
            //! register users check 
            $table->enum('is_reg',['0','1','2'])->after('rest_id')->default(0) ;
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