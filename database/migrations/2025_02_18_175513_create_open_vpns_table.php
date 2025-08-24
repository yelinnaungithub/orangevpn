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
        Schema::create('open_vpns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country_code');
            $table->longText('link');
            $table->string('username');
            $table->string('password');
            $table->boolean('isPremium');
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
        Schema::dropIfExists('open_vpns');
    }
};
