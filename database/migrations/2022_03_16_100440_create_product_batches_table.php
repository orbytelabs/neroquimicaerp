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
            $table->id('id_product_batch');
            $table->char('product_batch_name', 45);
            $table->decimal('product_batch_price');
            $table->decimal('product_batch_qty');
            $table->datetime('product_batch_validity');
            $table->integer('id_product');
            $table->datetime('created_at');
            $table->datetime('delete_at');


            $table->foreign('id_product')->references('id_product')->on('sys_product')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_product_batches');
    }
};
