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
        Schema::create('sys_routes', function (Blueprint $table) {
            $table->increments('id_route');
            $table->string('route', 90);
            $table->string('route_method', 45);
            $table->string('route_group', 90);
            $table->string('route_name', 120);
            $table->integer('route_menu');
            $table->string('route_menu_class', 45)->nullable();
            $table->string('route_menu_group', 45)->nullable();
            $table->string('route_menu_icon', 45)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sys_routes');
    }
};
