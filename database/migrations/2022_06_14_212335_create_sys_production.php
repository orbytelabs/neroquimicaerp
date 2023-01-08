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
        Schema::create('sys_productions', function (Blueprint $table) {
            $table->increments('id_production');
            $table->integer('created_by')->unsigned();
            $table->string('production_description',1024)->nullable();
            $table->string('production_number');
            $table->datetime('production_maxdate');
            $table->integer('production_status')->nullable();
            $table->integer('id_stock')->unsigned();

            $table->foreign('created_by')->references('id_user')->on('sys_users');
            $table->foreign('id_stock')->references('id_stock')->on('sys_stock');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sys_production_products', function (Blueprint $table) {
            $table->increments('id_production_product');
            $table->integer('id_product')->unsigned();
            $table->integer('id_packing')->unsigned()->nullable();
            $table->integer('id_production')->unsigned();
            $table->integer('production_product_status')->nullable();
            $table->string('production_product_batch');
            $table->float('production_product_qty', 12, 6);
            $table->float('production_product_remaining_qty', 12, 6);
            $table->string('production_product_description',1024)->nullable();
            $table->integer('id_product_batch')->unsigned()->nullable();
            
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');
            $table->foreign('id_production')->references('id_production')->on('sys_productions');
            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_packing')->references('id_product')->on('sys_products');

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
        Schema::dropIfExists('sys_productions');
    }
};
