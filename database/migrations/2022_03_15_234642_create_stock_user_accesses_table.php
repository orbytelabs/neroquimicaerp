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
        Schema::create('sys_stock_user_accesses', function (Blueprint $table) {
            $table->id('id_stock_user_access');
            $table->integer('id_stock');
            $table->integer('id_user');
            $table->integer('stock_user_access_permission');
            $table->foreign('id_stock')->references('id_stock')->on('sys_stock');
            $table->foreign('id_user')->references('id_user')->on('sys_user');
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
        Schema::dropIfExists('sys_stock_user_accesses');
    }
};
