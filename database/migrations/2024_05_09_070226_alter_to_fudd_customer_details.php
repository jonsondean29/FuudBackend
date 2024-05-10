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
            $table->enum('added_by_super' ,['0','1'])->after('type')->default('0') ;
            $table->integer('super_admin_id')->after('added_by_super')->default(0) ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fudd_customer_details', function (Blueprint $table) {
            //
        });
    }
};
