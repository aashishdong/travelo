<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();

            $table->text('language')->nullable();
            $table->text('designation')->nullable();
            $table->longText('content')->nullable();
            $table->string('slug')->nullable();
            $table->boolean('status')->default(0);
            $table->boolean('is_expert')->default(0);

            $table->unsignedBigInteger('teamCategory_id')->nullable();


            $table->longText('summery')->nullable();
            $table->integer('order_by')->nullable();
            $table->string('location')->nullable();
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
        Schema::dropIfExists('teams');
    }
}
