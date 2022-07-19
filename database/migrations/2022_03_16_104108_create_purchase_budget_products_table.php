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
        Schema::create('sys_purchase_budget_products', function (Blueprint $table) {
            $table->increments('id_purchase_budget_products');
            $table->integer('id_purchase_budget')->unsigned();
            $table->integer('id_product')->unsigned();
            $table->float('budget_product_price', 24, 4);
            $table->float('budget_product_qty', 14, 4);

            $table->foreign('id_purchase_budget')->references('id_purchase_budget')->on('sys_purchase_budgets');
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
        Schema::dropIfExists('sys_purchase_budget_products');
    }
};
