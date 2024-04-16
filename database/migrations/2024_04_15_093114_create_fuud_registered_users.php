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
        Schema::create('fuud_registered_users', function (Blueprint $table) {
            $table->bigIncrements('reg_user_id');
            $table->string('reg_user_fname');
            $table->string('reg_user_lname');
            $table->string('reg_user_email');
            $table->string('reg_user_phone');
            $table->integer('no_of_guests');
            $table->integer('rest_id');
            $table->integer('added_by');
            $table->enum('deleted',['0','1'])->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_registered_users');
    }
};