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
        Schema::create('sys_sale_invoice_correction', function (Blueprint $table) {
            $table->increments('id_sale_invoice_correction');

            $table->string('sale_invoice_correction_code')->nullable();
            $table->integer('sale_invoice_correction_number')->nullable();
            $table->string('sale_invoice_correction_description')->nullable();

            $table->integer('id_sale_invoice')->unsigned()->nullable();
            $table->foreign('id_sale_invoice')->references('id_sale_invoice')->on('sys_sale_invoice');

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
        Schema::dropIfExists('sys_sale_invoice_correction');
    }
};
