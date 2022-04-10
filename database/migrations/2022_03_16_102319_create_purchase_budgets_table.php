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
        Schema::create('sys_purchase_budgets', function (Blueprint $table) {
            $table->increments('id_purchase_budget');
            $table->integer('id_purchase_requests')->unsigned();
            $table->integer('id_provider')->unsigned();
            $table->integer('purchase_budget_deliverytime');
            $table->datetime('purchase_buget_maxdate');
            $table->float('purchase_buget_shippingprice', 5, 2);
            $table->char('purchase_buget_paymentterm', 45);
            $table->integer('purchase_buget_paymentmethod');
            
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');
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
        Schema::dropIfExists('sys_purchase_budgets');
    }
};
