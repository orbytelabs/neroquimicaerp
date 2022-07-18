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
        Schema::create('sys_purchase_invoice', function (Blueprint $table) {
            $table->increments('id_purchase_invoice');

            $table->integer('id_purchase_order')->unsigned();
            $table->string('purchase_invoice_issuer_name')->nullable();
            $table->string('purchase_invoice_issuer_nf_cod')->nullable();
            $table->string('purchase_invoice_issuer_access_key')->nullable();
            $table->string('purchase_invoice_issuer_operation_nature')->nullable();
            $table->string('purchase_invoice_issuer_authorization_protocol')->nullable();
            $table->string('purchase_invoice_ie')->nullable();
            $table->string('purchase_invoice_issuer_subst_tributary')->nullable();
            $table->string('purchase_invoice_issuer_cnpj')->nullable();
            $table->string('purchase_invoice_sender_name')->nullable();
            $table->string('purchase_invoice_sender_document')->nullable();
            $table->string('purchase_invoice_emition_date')->nullable();
            $table->string('purchase_invoice_sender_address')->nullable();
            $table->string('purchase_invoice_sender_district')->nullable();
            $table->string('purchase_invoice_sender_cep')->nullable();
            $table->string('purchase_invoice_entrace_date')->nullable();
            $table->string('purchase_invoice_sender_city')->nullable();
            $table->string('purchase_invoice_sender_phone')->nullable();
            $table->string('purchase_invoice_sender_uf')->nullable();
            $table->string('purchase_invoice_sender_ie')->nullable();
            $table->string('purchase_invoice_left_time')->nullable();
            $table->string('purchase_invoice_base_calc_icms')->nullable();
            $table->string('purchase_invoice_icms_value')->nullable();
            $table->string('purchase_invoice_base_calc_icms_subst')->nullable();
            $table->string('purchase_invoice_icms_value_subst')->nullable();
            $table->string('purchase_invoice_total_value_products')->nullable();
            $table->string('purchase_invoice_shipping_price')->nullable();
            $table->string('purchase_invoice_security_price')->nullable();
            $table->string('purchase_invoice_discount')->nullable();
            $table->string('purchase_invoice_other_expenses')->nullable();
            $table->string('purchase_invoice_npi_price')->nullable();
            $table->string('purchase_invoice_total_price_note')->nullable();
            $table->string('purchase_invoice_shipping_name')->nullable();
            $table->string('purchase_invoice_shipping_price_count')->nullable();
            $table->string('purchase_invoice_code_antt')->nullable();
            $table->string('purchase_invoice_license_plate')->nullable();
            $table->string('purchase_invoice_shipping_uf')->nullable();
            $table->string('purchase_invoice_shipping_document')->nullable();
            $table->string('purchase_invoice_shipping_address')->nullable();
            $table->string('purchase_invoice_shipping_city')->nullable();
            $table->string('purchase_invoice_shipping_uf_2')->nullable();
            $table->string('purchase_invoice_shipping_ie')->nullable();
            $table->string('purchase_invoice_shipping_quantity')->nullable();
            $table->string('purchase_invoice_shipping_specie')->nullable();
            $table->string('purchase_invoice_shipping_mark')->nullable();
            $table->string('purchase_invoice_shipping_number')->nullable();
            $table->string('purchase_invoice_shipping_gross_weight')->nullable();
            $table->string('purchase_invoice_shipping_net_weight')->nullable();
            
            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sys_purchase_invoice_products', function (Blueprint $table) {
            $table->increments('id_purchase_invoice_product');
            $table->integer('id_purchase_invoice')->unsigned();
            $table->integer('id_product')->unsigned();

            $table->string('purchase_invoice_product_cod')->nullable();
            $table->string('purchase_invoice_product_desc')->nullable();
            $table->string('purchase_invoice_product_ncmsh')->nullable();
            $table->string('purchase_invoice_product_cson')->nullable();
            $table->string('purchase_invoice_product_cfop')->nullable();
            $table->string('purchase_invoice_product_un')->nullable();
            $table->string('purchase_invoice_product_qty')->nullable();
            $table->string('purchase_invoice_product_val_un')->nullable();
            $table->string('purchase_invoice_product_val_total')->nullable();
            $table->string('purchase_invoice_product_scims')->nullable();
            $table->string('purchase_invoice_product_val_icms')->nullable();
            $table->string('purchase_invoice_product_alo_icms')->nullable();
            $table->string('purchase_invoice_product_alo_ipi')->nullable();

            $table->foreign('id_purchase_invoice')->references('id_purchase_invoice')->on('sys_purchase_invoice');
            $table->foreign('id_product')->references('id_product')->on('sys_products');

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
        Schema::dropIfExists('sys_invoice');
    }
};
