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
        Schema::create('sys_product_stocks', function (Blueprint $table) {
            $table->id('id_product_stock');
            $table->integer('id_product');
            $table->integer('id_stock');

            $table->foreign('id_product')->references('id_product')->on('sys_products')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_stock')->references('id_stock')->on('sys_stock')->onDelete('restrict')->onUpdate('restrict');
            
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
        Schema::dropIfExists('sys_product_stocks');
    }
};
