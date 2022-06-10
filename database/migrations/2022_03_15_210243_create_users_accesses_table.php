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
        Schema::create('sys_users_access', function (Blueprint $table) {
            $table->increments('id_users_access');
            $table->integer('id_user')->unsigned();
            $table->integer('id_route')->unsigned();

            $table->foreign('id_user')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_route')->references('id_route')->on('sys_routes')->onDelete('restrict')->onUpdate('restrict');
            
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
        Schema::dropIfExists('sys_users_access');
    }
};
