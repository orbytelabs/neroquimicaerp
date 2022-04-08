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
            $table->float('product_batch_price', 5, 2);
            $table->float('product_batch_qty', 5, 2);
            $table->datetime('product_batch_validity');
            $table->integer('id_product')->unsigned();

            $table->foreign('id_product')->references('id_product')->on('sys_products')->onDelete('restrict')->onUpdate('restrict');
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
