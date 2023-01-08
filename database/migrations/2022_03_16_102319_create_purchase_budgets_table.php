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
            $table->integer('id_purchase_request')->unsigned();
            $table->integer('id_provider')->unsigned();
            $table->integer('id_shipping')->unsigned();
            $table->integer('purchase_budget_deliverytime')->unsigned();
            $table->datetime('purchase_budget_maxdate');
            $table->float('purchase_budget_shippingprice', 7, 2);
            $table->string('purchase_budget_paymentterm');
            $table->string('purchase_budget_pix_key', 1024)->nullable();
            $table->integer('purchase_budget_paymentmethod');
            $table->string('purchase_budget_paymentbank')->nullable();
            $table->integer('purchase_budget_paymentagency')->nullable()->unsigned();
            $table->string('purchase_budget_paymentaccount')->nullable();
            $table->integer('purchase_budget_approvedby')->nullable();
            $table->integer('purchase_budget_approved')->nullable();
            
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->foreign('id_purchase_request')->references('id_purchase_request')->on('sys_purchase_requests');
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
