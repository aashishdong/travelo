<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNavigationMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Menu name (Home, Flight, etc.)
            $table->string('url');             // URL link
            $table->unsignedBigInteger('parent_id')->nullable(); // NULL for main menus, has ID for dropdown items
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('icon');
            // Foreign key constraint
            // $table->foreign('parent_id')->references('id')->on('navigation_menus')->onDelete('cascade');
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
        Schema::dropIfExists('navigation_menus');
    }
}
