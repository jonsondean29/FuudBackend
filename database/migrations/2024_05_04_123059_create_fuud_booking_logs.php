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
        Schema::create('fuud_booking_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('rest_id');
            $table->integer('no_of_guests');
            $table->date('book_date');  
            $table->string('slot_day');
            $table->integer('busy_seats');
            $table->integer('avail_seats');
            $table->integer('added_by');
            $table->integer('updated_by');
            $table->integer('updated_ip');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_booking_logs');
    }
};