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
        Schema::create('sys_quotations', function (Blueprint $table) {
            $table->increments('id_quotation');
            $table->string('quotation_code', 120)->nullable();
            $table->datetime('quotation_date')->nullable();
            $table->datetime('quotation_validation_date')->nullable();
            $table->integer('quotation_financial_regime')->nullable();
            $table->integer('quotation_delivery_method')->nullable();
            $table->integer('quotation_delivery_time')->nullable();
            $table->float('quotation_delivery_price', 21, 6)->nullable();
            $table->string('quotation_payment_terms')->nullable();
            $table->integer('quotation_payment_method')->nullable();
            $table->float('quotation_payment_discount', 7, 4)->nullable();
            $table->integer('quotation_status')->nullable();
            
            $table->integer('id_shipping')->unsigned()->nullable();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings');

            $table->integer('id_client')->unsigned()->nullable();
            $table->foreign('id_client')->references('id_client')->on('sys_clients');

            $table->integer('id_seller')->unsigned()->nullable();
            $table->foreign('id_seller')->references('id_user')->on('sys_users');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('sys_productions', function (Blueprint $table){
            $table->integer('id_quotation')->unsigned()->nullable();
            $table->foreign('id_quotation')->references('id_quotation')->on('sys_quotations');
        });

        Schema::create('sys_quotation_products', function (Blueprint $table) {
            $table->increments('id_quotation_product');
            $table->string('quotation_product_cest');
            $table->string('quotation_product_cfop');
            $table->float('quotation_product_purchase_price', 21, 5);
            $table->float('quotation_product_dilution', 6, 3);
            $table->float('quotation_product_tax', 6, 3);
            $table->float('quotation_product_seller_commission', 6, 3);
            $table->float('quotation_product_admin_tax', 6, 3);
            $table->float('quotation_product_packing_price', 21, 5);
            $table->float('quotation_product_expenses', 21, 5);
            $table->float('quotation_product_profit', 21, 5);
            $table->float('quotation_product_profit_percentage', 6, 2);
            $table->float('quotation_product_sale_price', 21, 5);
            $table->string('quotation_product_csosn');
            $table->float('quotation_product_quantity', 21, 4);
            $table->float('quotation_product_shipping_price', 21, 4);
            $table->float('quotation_product_total_price', 21, 4);
            $table->string('quotation_product_gtin');
            $table->float('quotation_product_icms', 21, 2)->nullable();
            $table->float('quotation_product_ipi', 21, 2)->nullable();

            $table->integer('id_product_batch')->unsigned()->nullable();
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');

            $table->integer('id_quotation')->unsigned();
            $table->foreign('id_quotation')->references('id_quotation')->on('sys_quotations');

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
        Schema::dropIfExists('sys_quotation');
    }
};
