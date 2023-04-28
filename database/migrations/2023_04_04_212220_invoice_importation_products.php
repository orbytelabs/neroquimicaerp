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
        Schema::create('sys_invoice_importation_products', function (Blueprint $table) {
            $table->increments('id_invoice_importation_product');
            $table->integer('id_product')->unsigned();
            $table->float('invoice_importation_product_quantity', 21, 6);
            $table->float('invoice_importation_product_purchase_price', 21, 6);
            $table->float('invoice_importation_product_total_price', 21, 6);
            $table->string('invoice_importation_product_cfop');
            $table->string('invoice_importation_product_cst');
            $table->float('invoice_importation_product_icms', 21,2)->nullable();
            $table->float('invoice_importation_product_ipi', 21,2)->nullable();
            $table->integer('id_invoice_importation')->unsigned()->nullable();

            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_invoice_importation')->references('id_invoice_importation')->on('sys_invoice_importation');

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
        Schema::dropIfExists('sys_invoice_importation_products');
    }
};
