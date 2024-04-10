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
        Schema::create('restaurant_shift_schedule', function (Blueprint $table) {
           
            $table->id();
            $table->integer('restaurant_id') ;
            $table->string('shift_name', 255);
            $table->integer('added_by');
            $table->enum('deleted' ,['0','1'])->default(1);
            $table->timestamps();

        });
    }

    /**DROP TABLE `restaurant_shift_schedule` ;
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_shift_schedule');
    }
};