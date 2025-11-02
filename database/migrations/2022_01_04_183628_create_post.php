<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePost extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post', function (Blueprint $table) {
            $table->id();
            $table->integer('cat_id')->nullable();
            $table->integer('sub_cat_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->text('title')->nullable();
            $table->string('thumbnail')->nullable();
            $table->text('details')->nullable();
            $table->date('post_date')->nullable();
            $table->string('post_author')->nullable();
            $table->text('post_tags')->nullable();
            $table->integer('headline')->nullable();
            $table->integer('bigthumbnail')->nullable();
            $table->integer('smallthumbnail')->nullable();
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
        Schema::dropIfExists('post');
    }
}
