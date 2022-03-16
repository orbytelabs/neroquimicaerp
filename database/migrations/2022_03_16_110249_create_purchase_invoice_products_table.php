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
        Schema::create('sys_purchase_invoice_products', function (Blueprint $table) {
            $table->id('id_purchase_invoice_product');
            $table->integer('id_purchase_invoice');
            $table->integer('id_product');
            $table->integer('id_product_batch');
            $table->integer('purchase_invoice_product_cfop');
            $table->integer('purchase_invoice_product_cst');
            $table->decimal('purchase_invoice_product_qty');
            $table->decimal('purchase_invoice_product_value');
            $table->decimal('purchase_invoice_product_percentipi');
            $table->decimal('purchase_invoice_product_percenticms');
            $table->decimal('purchase_invoice_product_discount');

            $table->foreign('id_purchase_invoice_product')->references('id_purchase_invoice_product')->on('sys_purchase_invoice');
            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');
            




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
        Schema::dropIfExists('sys_purchase_invoice_products');
    }
};
