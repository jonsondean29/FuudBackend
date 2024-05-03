<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function PHPUnit\Framework\isFalse;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fuud_restaurant_users', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_id');
            $table->string('user_first_name')->nullable(false);
            $table->string('user_last_name')->nullable(false);
            $table->string('user_phone')->nullable(isFalse());
            $table->string('user_email')->nullable(false);
            $table->string('user_password')->nullable(false);
            $table->string('user_rest_mapping')->nullable(false);
            $table->string('user_rest_name')->nullable(false);
            $table->string('user_type')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_restaurant_users');
    }
};