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
        Schema::create('sys_purchase_order_payments', function (Blueprint $table) {
            $table->increments('id_purchase_order_payment');
            $table->integer('id_purchase_order')->unsigned();
            $table->string('purchase_order_payment_number')->nullable();
            $table->float('purchase_order_payment_value', 10, 2);
            $table->integer('purchase_order_payment_type')->unsigned()->nullable();
            $table->string('purchase_order_payment_user_name')->nullable();
            $table->datetime('purchase_order_payment_date')->nullable();
            
            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');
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
        Schema::dropIfExists('sys_purchase_order_payments');
    }
};
