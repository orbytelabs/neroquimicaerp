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
        Schema::create('sys_purchase_request_products', function (Blueprint $table) {
            $table->increments('purchase_request_products');
            $table->float('purchase_request_product_qty', 5, 2);
            $table->integer('id_product')->unsigned();
            $table->integer('id_purchase_requests')->unsigned();

            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_purchase_requests')->references('id_purchase_requests')->on('sys_purchase_requests');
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
        Schema::dropIfExists('sys_purchase_request_products');
    }
};
