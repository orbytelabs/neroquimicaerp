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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->increments('id_purchase_order');
            $table->datetime('created_at');
            $table->integer('id_purchase_request')->unsigned();
            $table->integer('id_provider')->unsigned();
            $table->integer('id_purchase_budget')->unsigned();
            $table->integer('id_status')->unsigned();

            $table->foreign('id_purchase_request')->references('id_purchase_request')->on('sys_purchase_requests');
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');
            $table->foreign('id_status')->references('id_status')->on('sys_status');
            $table->foreign('id_purchase_budget')->references('id_purchase_budget')->on('sys_purchase_budgets');
            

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
        Schema::dropIfExists('purchase_orders');
    }
};
