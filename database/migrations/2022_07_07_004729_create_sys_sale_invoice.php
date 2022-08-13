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
        Schema::create('sys_sale_invoice', function (Blueprint $table) {
            $table->increments('id_sale_invoice');
            
            $table->string('sale_invoice_code');
            $table->string('sale_invoice_description')->nullable();
            $table->string('sale_invoice_nature')->nullable();
            $table->float('sale_invoice_expenses', 21, 6)->nullable();
            $table->float('sale_invoice_weight', 21, 6)->nullable();
            $table->float('sale_invoice_liquid_weight', 21, 6)->nullable();
            
            $table->string('sale_invoice_nfe_key')->nullable();
            $table->string('sale_invoice_delivery_method')->nullable();
            $table->float('sale_invoice_volume', 21, 6)->nullable();
            $table->integer('sale_invoice_delivery_time')->nullable();
            $table->string('sale_invoice_payment_terms')->nullable();
            $table->string('sale_invoice_status')->nullable();

            $table->string('sale_invoice_status_desc')->nullable();
            $table->string('sale_invoice_pdf')->nullable();
            $table->string('sale_invoice_xml')->nullable();
            $table->string('sale_invoice_number')->nullable();
            $table->string('sale_invoice_serie')->nullable();
            $table->string('sale_invoice_access_key')->nullable();
            $table->datetime('sale_invoice_auth_date')->nullable();
            $table->string('sale_invoice_protocol')->nullable();
            $table->datetime('sale_invoice_cancel_date')->nullable();

            $table->integer('sale_invoice_cst_icms')->nullable();
            $table->integer('sale_invoice_cst_ipi')->nullable();
            $table->integer('sale_invoice_type')->default(0);

            $table->string('sale_invoice_cancel_code')->nullable();

            //$table->string('sale_invoice_correction_code')->nullable();
            //$table->integer('sale_invoice_correction_number')->nullable();
            //$table->string('sale_invoice_correction_description')->nullable();

            $table->integer('id_sale')->unsigned()->nullable();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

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
        Schema::dropIfExists('sys_sale_invoice');
    }
};
