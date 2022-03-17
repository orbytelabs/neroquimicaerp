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
            $table->intenger('id_product');
            $table->decimal('stock_requisition_product_qty');
            $table->intenger('id_stock_requisition')->unsigned();

            $table->foreign('id_product')->references('id_product')->on('sys_products')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_stock_requisition')->references('id_stock_requisition')->on('sys_stock_requisitions')->onDelete('cascade')->onUpdate('cascade');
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
