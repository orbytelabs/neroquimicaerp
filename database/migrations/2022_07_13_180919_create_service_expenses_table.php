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

            $table->integer('id_product')->unsigned()->nullable();
            $table->integer('id_service')->unsigned()->nullable();
            $table->integer('service_product_qty')->nullable();
            $table->string('service_manual')->nullable();
            $table->integer('service_manual_qty')->nullable();
            $table->integer('service_total')->nullable();
            $table->float('service_manual_value')->nullable();
            $table->integer('service_manual_unit')->nullable();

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
