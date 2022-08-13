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
        Schema::create('sys_sub_routes', function (Blueprint $table) {
            $table->increments('id_sub_route');
            $table->integer('id_route')->unsigned();

            $table->string('route', 90);
            $table->string('route_method', 45);

            $table->foreign('id_route')->references('id_route')->on('sys_routes')->onDelete('restrict')->onUpdate('restrict');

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
        Schema::dropIfExists('sub_routes');
    }
};
