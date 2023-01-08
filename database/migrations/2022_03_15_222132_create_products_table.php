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
        Schema::create('sys_products', function (Blueprint $table) {
            $table->increments('id_product');
            $table->string('product_name', 255);
            $table->string('product_sku', 45);
            $table->integer('product_ncm');
            $table->integer('product_cest');
            $table->float('product_stock_low', 21, 4);
            $table->integer('id_product_type')->unsigned();
            $table->integer('id_product_category')->unsigned();
            $table->string('product_description', 1024);
            $table->string('product_unit', 6);
            $table->integer('product_active');
            $table->float('product_ipi', 21, 2)->nullable();
            
            $table->float('product_pis', 21, 2)->unsigned();
            $table->float('product_cofins', 21, 2)->unsigned();
            $table->int('product_cfop', 4)->unsigned();
            $table->string('product_cst', 3)->unsigned();

            $table->foreign('id_product_type')->references('id_product_type')->on('sys_product_types')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_product_category')->references('id_product_category')->on('sys_product_categorys')->onDelete('restrict')->onUpdate('restrict');
            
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
        Schema::dropIfExists('sys_products');
    }
};
