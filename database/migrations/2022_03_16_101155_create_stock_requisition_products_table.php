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
            $table->id('id_stock_requisition_product');
            $table->intenger('id_product');
            $table->decimal('stock_requisition_product_qty');
            $table->intenger('id_stock_requisition');


            $table->foreign('id_stock_requisition')->references('id_stock_requisition')->on('sys_stock_requisitions')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('sys_stock_requisition_products');
    }
};
