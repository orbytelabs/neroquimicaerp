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
        Schema::create('sys_product_batches', function (Blueprint $table) {
            $table->increments('id_product_batch');
            $table->char('product_batch_name', 45);
            $table->float('product_batch_price', 21, 4);
            $table->float('product_batch_qty', 21, 2);
            $table->float('product_batch_act_qty', 21, 2);
            $table->datetime('product_batch_validity');
            $table->float('product_batch_ipi', 21, 2)->nullable();
            $table->float('product_batch_icms', 21, 2)->nullable();

            $table->integer('id_stock')->unsigned();
            $table->foreign('id_stock')->references('id_stock')->on('sys_stock');

            $table->integer('id_product')->unsigned();
            $table->foreign('id_product')->references('id_product')->on('sys_products');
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
        Schema::dropIfExists('sys_product_batches');
    }
};
