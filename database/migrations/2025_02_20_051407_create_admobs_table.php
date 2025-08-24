<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admobs', function (Blueprint $table) {
            $table->id();
            $table->boolean('status');
            $table->string('banner_ads_id');
            $table->string('interstistial_ads_id');
            $table->string('rewarded_app_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admobs');
    }
};
