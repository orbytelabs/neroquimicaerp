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
        Schema::create('sys_product_taxes', function (Blueprint $table) {
            $table->increments('id_product_tax');
            $table->string('product_tax_state');
            $table->float('product_tax_value');

            $table->integer('id_product')->unsigned();
            $table->foreign('id_product')->references('id_product')->on('sys_products');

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
        Schema::dropIfExists('sys_product_taxes');
    }
};
