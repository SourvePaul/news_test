<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ad', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->nullable();
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->string('topheader1')->nullable();
            $table->string('topheader2')->nullable();
            $table->string('headsidead1')->nullable();
            $table->string('headsidead2')->nullable();
            $table->string('headsidead3')->nullable();
            $table->string('singlepagead')->nullable();
            $table->string('catarcivead')->nullable();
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
        Schema::dropIfExists('ad');
    }
}
