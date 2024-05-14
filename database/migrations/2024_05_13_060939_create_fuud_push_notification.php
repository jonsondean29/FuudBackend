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
        Schema::create('fuud_push_notification', function (Blueprint $table) {
            $table->id();
            $table->string('msg_title')->nullable(false) ;
            $table->string('msg_body');
            $table->enum('user_type_selected' ,['0','1']);   # 0 for  all and 1 for selected
            $table->string('users_id')->nullable(true) ;
            $table->integer('added_by_super')->Default(1) ;
            $table->integer('added_by') ;
            $table->string('sent_ip_addr') ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_push_notification');
    }
};
