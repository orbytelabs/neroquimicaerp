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
        Schema::create('sys_service_expenses', function (Blueprint $table) {

            $table->increments('id_service_expense');

            $table->integer('id_service')->unsigned()->nullable();
            $table->integer('id_product')->unsigned()->nullable();
            $table->string('service_expense_name')->nullable();
            $table->integer('service_expense_qty');
            $table->integer('service_expense_medium');
            $table->float('service_expense_total');
            $table->string('service_expense_unit')->nullable();

            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_service')->references('id_service')->on('sys_services');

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
        Schema::dropIfExists('sys_service_expenses');
    }
};
