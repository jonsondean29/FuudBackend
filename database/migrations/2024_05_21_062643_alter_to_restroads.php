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
        Schema::table('restroads', function (Blueprint $table) {
            $table->string('ad_view')->after('restroid') ;
            $table->string('ad_type')->after('ad_view') ;

            $table->longText('ad_placement_selector')->after('adsposition')->nullable(true) ;
            $table->string('ad_title')->after('ad_placement_selector')->nullable(true)  ;
            $table->longText('ad_description')->after('ad_title')->nullable(true)  ;
            $table->string('ad_image')->after('ad_title')->nullable(true)  ;
            $table->string('target_url')->after('ad_title') ;
            $table->enum('is_disabled' ,['0','1'])->after('target_url')->default('0') ;
            $table->integer('added_by') ;
            $table->timestamps() ;

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restroads', function (Blueprint $table) {
            
        });
    }
};
