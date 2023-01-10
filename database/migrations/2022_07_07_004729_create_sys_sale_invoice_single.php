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
        Schema::create('sys_invoice_single', function (Blueprint $table) {
            $table->increments('id_invoice_single');
            
            $table->string('invoice_single_code');
            $table->string('invoice_single_description')->nullable();
            $table->string('invoice_single_nature')->nullable();
            $table->float('invoice_single_expenses', 21, 6)->nullable();
            $table->float('invoice_single_weight', 21, 6)->nullable();
            $table->float('invoice_single_liquid_weight', 21, 6)->nullable();
            
            $table->string('invoice_single_nfe_key')->nullable();
            $table->string('invoice_single_delivery_method')->nullable();
            $table->float('invoice_single_volume', 21, 6)->nullable();
            $table->integer('invoice_single_delivery_time')->nullable();
            $table->string('invoice_single_payment_terms')->nullable();
            $table->string('invoice_single_status')->nullable();

            $table->string('invoice_single_status_desc')->nullable();
            $table->string('invoice_single_pdf')->nullable();
            $table->string('invoice_single_xml')->nullable();
            $table->string('invoice_single_number')->nullable();
            $table->string('invoice_single_serie')->nullable();
            $table->string('invoice_single_access_key')->nullable();
            $table->datetime('invoice_single_auth_date')->nullable();
            $table->string('invoice_single_protocol')->nullable();
            $table->datetime('invoice_single_cancel_date')->nullable();
            $table->string('invoice_single_access_key_cancel')->nullable();

            $table->integer('invoice_single_cst_icms')->nullable();
            $table->integer('invoice_single_cst_ipi')->nullable();
            $table->integer('invoice_single_type')->default(0);

            $table->string('invoice_single_cancel_code')->nullable();

            //$table->string('sale_invoice_single_correction_code')->nullable();
            //$table->integer('sale_invoice_single_correction_number')->nullable();
            //$table->string('sale_invoice_single_correction_description')->nullable();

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
