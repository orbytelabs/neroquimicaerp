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
        Schema::create('sys_production_compositions', function (Blueprint $table) {
            $table->increments('id_production_composition');
            $table->integer('id_product')->unsigned();
            $table->integer('id_product_batch')->unsigned();
            $table->integer('id_new_product_batch')->unsigned()->nullable();
            $table->integer('id_production_product')->unsigned();
            $table->float('production_composition_qty', 12, 6);
            $table->float('production_composition_approved_qty', 12, 6)->nullable();
            $table->integer('production_composition_status')->unsigned();
            $table->integer('id_stock_requisition')->unsigned();

            $table->foreign('id_production_product')->references('id_production_product')->on('sys_production_products');
            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_stock_requisition')->references('id_stock_requisition')->on('sys_stock_requisitions');
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');
            $table->foreign('id_new_product_batch')->references('id_product_batch')->on('sys_product_batches');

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
        Schema::dropIfExists('sys_production_compositions');
    }
};
