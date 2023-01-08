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
        Schema::create('sys_stock_requisition_products', function (Blueprint $table) {
            $table->increments('id_stock_requisition_product');
            $table->integer('id_product')->unsigned();
            $table->float('stock_requisition_product_qty', 12, 5);
            $table->integer('id_stock_requisition')->unsigned();
            $table->integer('id_product_batch')->unsigned()->nullable();
            $table->float('stock_requisition_approved_qty', 12, 5);
            

            $table->foreign('id_product')->references('id_product')->on('sys_products')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_stock_requisition')->references('id_stock_requisition')->on('sys_stock_requisitions')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_stock_requisition_products');
    }
};
