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
        Schema::create('restaurant_tables_occupied_status', function (Blueprint $table) {
            $table->id();
            $table->integer('rest_id');
            $table->integer('table_id');
            $table->enum('is_occupied' ,['0' ,'1' ,'2'])->default(0);
            $table->integer('added_by' , session('customer_id')) ;
            $table->enum('deleted' ,['0' ,'1'])->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_tables_occupied_status');
    }
};