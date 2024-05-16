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
        Schema::create('fuud_tags', function (Blueprint $table) {
            $table->id();
            $table->integer('parentid')->nullable(false);
            $table->string('tag_name')->nullable(false);
            $table->integer('added_by_super')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuud_tags');
    }
};
