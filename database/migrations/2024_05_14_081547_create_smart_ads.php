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
        Schema::create('smart_ads', function (Blueprint $table) {
            $table->id();
            $table->string('ad_view') ;
            $table->string('ad_type') ;
            $table->string('ad_placement') ;
            $table->string('ad_placement_selector') ;
            $table->string('ad_title') ;
            $table->string('ad_description') ;
            $table->string('ad_image') ;
            $table->string('target_url') ;
            $table->enum('is_disabled' ,['0' ,'1']) ;
            $table->integer('added_by') ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_ads');
    }
};
