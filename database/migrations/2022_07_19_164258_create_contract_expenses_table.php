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
        Schema::create('sys_contract_expense', function (Blueprint $table) {

            $table->increments('id_contract_expense');
            $table->string('name_expense_service')->nullable();
            $table->integer('value_expense');
            $table->datetime('date_expense')->nullable();
            $table->integer('batch_expense')->nullable();
            $table->integer('contract_expense_order')->nullable();
            $table->integer('id_contract')->unsigned();
            $table->integer('id_product')->unsigned()->nullable();


            $table->foreign('id_contract')->references('id_contract')->on('sys_contracts');
            $table->foreign('id_product')->references('id_product')->on('sys_products');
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
        Schema::dropIfExists('sys_contract_expense');
    }
};
