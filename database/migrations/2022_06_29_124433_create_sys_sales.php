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
        Schema::create('sys_sales', function (Blueprint $table) {
            $table->increments('id_sale');
            $table->string('sale_code', 120)->nullable();
            $table->datetime('sale_date')->nullable();
            $table->datetime('sale_validation_date')->nullable();
            $table->integer('sale_financial_regime')->nullable();
            $table->integer('sale_delivery_method')->nullable();
            $table->integer('sale_delivery_time')->nullable();
            $table->float('sale_delivery_price', 21, 6)->nullable();
            $table->string('sale_payment_terms')->nullable();
            $table->integer('sale_payment_method')->nullable();
            $table->float('sale_payment_discount', 7, 4)->nullable();
            $table->string('sale_status')->nullable();
            $table->string('sale_shipping_code')->nullable();
            $table->integer('sale_type');

            $table->integer('id_client')->unsigned()->nullable();
            $table->foreign('id_client')->references('id_client')->on('sys_clients');

            $table->integer('id_shipping')->unsigned()->nullable();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->integer('id_quotation')->unsigned()->nullable();
            $table->foreign('id_quotation')->references('id_quotation')->on('sys_quotations');

            $table->integer('id_seller')->unsigned()->nullable();
            $table->foreign('id_seller')->references('id_user')->on('sys_users');

            $table->timestamps();
            $table->softDeletes();
        });


        Schema::create('sys_sale_products', function (Blueprint $table) {
            $table->increments('id_sale_product');
            $table->string('sale_product_cest');
            $table->string('sale_product_cfop');
            $table->float('sale_product_purchase_price', 21, 5);
            $table->float('sale_product_dilution', 6, 3);
            $table->float('sale_product_seller_commission', 6, 3);
            $table->float('sale_product_admin_tax', 6, 3);
            $table->float('sale_product_packing_price', 21, 5);
            $table->float('sale_product_expenses', 21, 5);
            $table->float('sale_product_profit', 21, 5);
            $table->float('sale_product_profit_percentage', 6, 2);
            $table->float('sale_product_sale_price', 21, 5);
            $table->string('sale_product_csosn');
            $table->float('sale_product_quantity', 21, 4);
            $table->float('sale_product_shipping_price', 21, 4);
            $table->float('sale_product_total_price', 21, 4);
            $table->string('sale_product_gtin');
            $table->float('sale_product_icms', 21,2)->nullable();
            $table->float('sale_product_ipi', 21,2)->nullable();

            $table->integer('id_product_batch')->unsigned()->nullable();
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');

            $table->integer('id_sale')->unsigned();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->integer('id_product')->unsigned();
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
        Schema::dropIfExists('sys_sales');
    }
};
