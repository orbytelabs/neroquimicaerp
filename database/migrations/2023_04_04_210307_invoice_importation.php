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
        Schema::create('sys_invoice_importation', function (Blueprint $table) {
            $table->increments('id_invoice_importation');
            
            $table->string('invoice_importation_code');
            $table->string('invoice_importation_description')->nullable();
            $table->string('invoice_importation_nature')->nullable();
            $table->float('invoice_importation_expenses', 21, 6)->nullable();
            $table->float('invoice_importation_weight', 21, 6)->nullable();
            $table->float('invoice_importation_liquid_weight', 21, 6)->nullable();
            
            $table->string('invoice_importation_nfe_key')->nullable();
            $table->string('invoice_importation_delivery_method')->nullable();
            $table->float('invoice_importation_volume', 21, 6)->nullable();
            $table->float('invoice_importation_pis', 21, 6)->nullable();
            $table->float('invoice_importation_cofins', 21, 6)->nullable();
            $table->integer('invoice_importation_delivery_time')->nullable();
            $table->string('invoice_importation_payment_terms')->nullable();
            $table->string('invoice_importation_status')->nullable();

            $table->string('invoice_importation_status_desc')->nullable();
            $table->string('invoice_importation_pdf')->nullable();
            $table->string('invoice_importation_xml')->nullable();
            $table->string('invoice_importation_number')->nullable();
            $table->string('invoice_importation_acdraw')->nullable(); 
            $table->string('invoice_importation_serie')->nullable();
            $table->string('invoice_importation_access_key')->nullable();
            $table->datetime('invoice_importation_auth_date')->nullable();
            $table->string('invoice_importation_protocol')->nullable();
            $table->datetime('invoice_importation_cancel_date')->nullable();
            $table->string('invoice_importation_access_key_cancel')->nullable();

            $table->integer('invoice_importation_cst_icms')->nullable();
            $table->integer('invoice_importation_cst_ipi')->nullable();
            $table->integer('invoice_importation_type')->default(0);

            $table->string('invoice_importation_cancel_code')->nullable();

            $table->integer('id_shipping')->unsigned()->nullable();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->integer('id_provider')->unsigned();
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');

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
        Schema::dropIfExists('sys_invoice_importation');
    }
};
