<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() : void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
             $table->string('title');

        
        $table->string('youtube_url');

       
        $table->string('thumbnail');

      
        $table->text('description')->nullable();

        $table->string('duration')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('videos');
    }
}
