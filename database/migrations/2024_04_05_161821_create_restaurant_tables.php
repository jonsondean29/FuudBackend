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
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('table_unique_id', 255);
            $table->integer('rest_id')->nullable(false);
            $table->string('table_no', 255)->nullable(false);
            $table->integer('min_cover')->nullable(false);
            $table->integer('max_cover')->nullable(false);
            $table->enum('online_status', ['0', '1', '2'])->default('1')->nullable(false);
            $table->integer('added_by')->nullable(false);
            $table->enum('deleted', ['0', '1'])->default('1')->nullable(false);
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_tables');
    }
};