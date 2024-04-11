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
        Schema::create('customer_email_change_otp', function (Blueprint $table) {
            $table->id();
            $table->integer('cust_id');
            $table->string('cust_change_email_id');
            $table->string('otp_temp',100);
            $table->string('otp_expired_time');
            $table->enum('cust_is_otp_verified_change' ,['0','1'])->default(0);
            $table->enum('deleted' ,['0','1'])->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_email_change__o_t_p');
    }
};