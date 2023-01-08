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
        //
        Schema::create('sys_cashbooks', function (Blueprint $table) {
            $table->increments('id_cashbook');
            $table->string('cashbook_title', 255);
            $table->string('cashbook_description', 1024)->nullable();
            $table->integer('cashbook_type');
            $table->datetime('cashbook_date');
            $table->float('cashbook_value', 21, 4);
            $table->integer('cashbook_recurrence');
            $table->integer('cashbook_recurrencetime')->nullable();
            $table->integer('cashbook_paymentinfo');
            $table->integer('cashbook_paymentinfotype')->nullable();
            $table->string('cashbook_pixkey')->nullable();
            $table->string('cashbook_pibank')->nullable();
            $table->string('cashbook_piagency')->nullable();
            $table->string('cashbook_piaccount')->nullable();

            $table->integer('id_sale')->unsigned()->nullable();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->integer('id_purchase_order')->unsigned()->nullable();
            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');
            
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
        Schema::dropIfExists('sys_cashbook');
    }
};
