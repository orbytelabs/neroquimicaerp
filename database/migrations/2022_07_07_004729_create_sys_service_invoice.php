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

            $table->string('invoice_service_code', 255);
            $table->string('invoice_service_payment_condition', 255);
            $table->string('invoice_service_payment_method', 255);
            $table->integer('invoice_service_number');
            $table->integer('invoice_service_serie');
            $table->string('invoice_service_access_key', 255);


            $table->integer('invoice_service_volume');
            $table->string('invoice_service_species', 255);
            $table->string('invoice_service_brand', 255);
            $table->integer('invoice_service_numeration', 255);
            $table->float('invoice_service_liquid', 21, 6);
            $table->float('invoice_service_brute', 21, 6);

            $table->integer('id_shipping')->unsigned();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->integer('id_provider')->unsigned();
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');


            $table->timestamps();
            $table->softdelets();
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
