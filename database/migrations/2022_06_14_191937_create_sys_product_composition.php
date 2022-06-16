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
        Schema::create('sys_product_composition', function (Blueprint $table) {
            $table->increments('id_product_composition');

            $table->integer('id_product')->unsigned();
            $table->integer('id_composition')->unsigned();
            $table->float('product_composition_qty', 12, 6);

            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_composition')->references('id_product')->on('sys_products');

            $table->softDeletes();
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
        Schema::dropIfExists('sys_product_composition');
    }
};
