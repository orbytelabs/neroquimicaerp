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
            $table->integer('id_provider')->unsigned();
            $table->integer('id_shipping')->unsigned();

            $table->string('purchase_invoice_number');
            $table->integer('purchase_invoice_serie');
            $table->string('purchase_invoice_access_key', 1024);
            $table->string('purchase_invoice_auth_protocol', 1024);
            $table->string('purchase_invoice_nature', 1024);
            $table->datetime('purchase_invoice_emission_date');
            $table->datetime('purchase_invoice_exit_date');
            $table->time('purchase_invoice_exit_hour');
            
            $table->float('purchase_invoice_bc_icms', 28, 6);
            $table->float('purchase_invoice_val_icms', 28, 6);
            $table->float('purchase_invoice_bc_icms_st', 28, 6);
            $table->float('purchase_invoice_val_icms_st', 28, 6);
            $table->float('purchase_invoice_total_products', 28, 6);
            $table->float('purchase_invoice_shipping_price', 28, 6);
            $table->float('purchase_invoice_security_price', 28, 6);
            $table->float('purchase_invoice_discount', 28, 6);
            $table->float('purchase_invoice_val_ipi', 28, 6);
            $table->float('purchase_invoice_total', 28, 6);
            $table->float('purchase_invoice_expenses', 28, 6);

            $table->string('purchase_invoice_type_shipping');
            $table->string('purchase_invoice_antt')->nullable();
            $table->string('purchase_invoice_vehicle_plate')->nullable();
            $table->integer('purchase_invoice_volume');
            $table->string('purchase_invoice_species')->nullable();
            $table->float('purchase_invoice_gross_weight', 24, 2);
            $table->float('purchase_invoice_liquid_weight', 24, 2);

            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sys_purchase_invoice_products', function (Blueprint $table) {
            $table->increments('id_purchase_invoice_product');
            $table->integer('id_purchase_invoice')->unsigned();
            $table->integer('id_product')->unsigned();
            $table->integer('id_product_batch')->unsigned();

            $table->float('purchase_invoice_product_total', 28, 6);
            $table->float('purchase_invoice_product_qty', 28, 6);
            $table->float('purchase_invoice_product_price', 28, 6);
            $table->string('purchase_invoice_product_ncmsh');
            $table->string('purchase_invoice_product_cst');
            $table->string('purchase_invoice_product_cfop');
            $table->float('purchase_invoice_product_alq_ipi', 28, 6);
            $table->float('purchase_invoice_product_bcicms', 28, 6);
            $table->float('purchase_invoice_product_alq_icms', 28, 6);
            $table->float('purchase_invoice_product_val_icms', 28, 6);
            $table->float('purchase_invoice_product_bcicms_st', 28, 6);
            $table->float('purchase_invoice_product_alq_icms_st', 28, 6);
            $table->float('purchase_invoice_product_val_icms_st', 28, 6);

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
        Schema::dropIfExists('sys_purchase_invoice_products');
        Schema::dropIfExists('sys_purchase_invoice');
    }
};
