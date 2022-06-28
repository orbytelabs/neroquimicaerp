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
        Schema::create('sys_product_patrimony', function (Blueprint $table) {
            $table->increments('id_product_patrimony');
            $table->string('product_patrimony_tag', 120);
            $table->datetime('product_patrimony_date');
            $table->string('product_patrimony_model',120);
            $table->string('product_patrimony_brand',120);
            $table->string('product_patrimony_serial',120);
            $table->string('product_patrimony_specs',600);
            $table->string('product_patrimony_acessories',600);
            $table->datetime('product_patrimony_acquisition_date');
            $table->float('product_patrimony_price', 21, 4);
            $table->string('product_patrimony_status', 200);

            $table->integer('id_product')->unsigned();
            $table->foreign('id_product')->references('id_product')->on('sys_products');
            
            $table->integer('id_department')->unsigned();
            $table->foreign('id_department')->references('id_department')->on('sys_departments');
            
            $table->integer('id_product_batch')->unsigned();
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');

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
        Schema::dropIfExists('sys_product_patrimony');
    }
};
