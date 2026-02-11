<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFixeddeparturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     * 'tour_id','date_range','quota','price'
     */
    public function up()
    {
        Schema::create('fixeddepartures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tour_id')->nullable();
            $table->json('date_range')->nullable();
            $table->string('daterange')->nullable();
            $table->string('quota')->nullable();
            $table->string('price')->nullable();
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
        Schema::dropIfExists('fixeddepartures');
    }
}
