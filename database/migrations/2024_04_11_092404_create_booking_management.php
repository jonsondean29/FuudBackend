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
        Schema::create('fuud_booking_management', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name')->nullable(false);
            $table->string('guest_phone')->nullable(true);
            $table->string('guest_email');
            $table->integer('rest_id')->nullable(false);
            $table->string('time_slot')->nullable(false); 
            $table->integer('table_id')->nullable(true); 
            $table->string('total_price')->nullable(true);
            $table->integer('added_by');
            $table->enum('deleted' ,['0' ,'1']);
            $table->timestamps();
        });
    }

    // ,'guest_phone' ,'guest_email','rest_id' ,'time_slot' ,'table_id','table_no' ,'total_price' ,'
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_management');
    }
};