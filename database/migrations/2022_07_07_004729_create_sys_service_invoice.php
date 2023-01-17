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
        Schema::create('sys_invoice_service', function (Blueprint $table) {
            $table->increments('id_invoice_service');

            $table->string('invoice_service_code', 255)->nullable();
            $table->string('invoice_service_payment_condition', 255)->nullable();
            $table->string('invoice_service_payment_method', 255)->nullable();
            $table->integer('invoice_service_number')->nullable();
            $table->string('invoice_service_serie', 255)->nullable();
            $table->string('invoice_service_access_key', 255)->nullable();


            $table->integer('invoice_service_volume')->nullable();
            $table->string('invoice_service_species', 255)->nullable();
            $table->string('invoice_service_brand', 255)->nullable();
            $table->integer('invoice_service_numeration')->nullable();
            $table->float('invoice_service_liquid', 21, 6)->nullable();
            $table->float('invoice_service_brute', 21, 6)->nullable();

            $table->integer('id_shipping')->unsigned()->nullable();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->integer('id_provider')->unsigned();
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');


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
        Schema::dropIfExists('sys_sale_invoice');
    }
};
