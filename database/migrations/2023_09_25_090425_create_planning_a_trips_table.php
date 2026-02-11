<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanningATripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('planning_a_trips', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->integer('contact')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('how_you_travelling')->nullable();
            $table->string('arrival_date')->nullable();
            $table->string('destination')->nullable();
            $table->string('trip')->nullable();
            $table->string('accommodation')->nullable();
            $table->string('budget_range')->nullable();
            $table->string('queries')->nullable();
            $table->string('budgettype')->nullable();
            $table->string('arrivaldatetype')->nullable();
            $table->string('information_giver')->nullable();
            $table->string('departure-date')->nullable();
            $table->string('departure-date')->nullable();
            $table->string('currentphase')->nullable();
            $table->string('lookingfor')->nullable();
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
        Schema::dropIfExists('planning_a_trips');
    }
}
