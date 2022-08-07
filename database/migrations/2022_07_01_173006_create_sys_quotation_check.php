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
        Schema::create('sys_quotation_check', function (Blueprint $table) {
            $table->increments('id_quotation_check');
            $table->string('quotation_check_number');
            $table->float('quotation_check_value', 21, 4)->nullable();
            $table->integer('quotation_check_crossed')->nullable();
            $table->integer('quotation_check_nominal')->nullable();
            $table->string('quotation_check_person_name', 255)->nullable();
            $table->datetime('quotation_check_maxdate')->nullable();

            $table->integer('id_quotation')->unsigned();
            $table->foreign('id_quotation')->references('id_quotation')->on('sys_quotations');

            $table->timestamps();
        });

        Schema::create('sys_checks', function (Blueprint $table) {
            $table->increments('id_check');
            $table->string('check_number');
            $table->float('check_value', 21, 4)->nullable();
            $table->integer('check_crossed')->nullable();
            $table->integer('check_nominal')->nullable();
            $table->string('check_person_name', 255)->nullable();
            $table->datetime('check_maxdate')->nullable();
            $table->integer('check_status'); 

            $table->integer('id_sale')->unsigned()->nullable();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->integer('id_purchase_order')->unsigned()->nullable();
            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');

            $table->integer('id_cashbook')->unsigned()->nullable();
            $table->foreign('id_cashbook')->references('id_cashbook')->on('sys_cashbooks');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sys_sale_billet', function (Blueprint $table) {
            $table->increments('id_sale_billet');
            $table->string('sale_billet_number');
            $table->string('sale_billet_recipient',255)->nullable();
            $table->string('sale_billet_payer', 255)->nullable();
            $table->string('sale_billet_number_barcode', 255)->nullable();
            $table->float('sale_billet_value', 21, 4)->nullable();
            $table->datetime('sale_billet_maxdate')->nullable();

            $table->integer('id_sale')->unsigned();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->timestamps();
        });

        Schema::create('sys_billets', function (Blueprint $table) {
            $table->increments('id_billet');
            $table->string('billet_number');
            $table->string('billet_recipient',255);
            $table->string('billet_payer', 255);
            $table->string('billet_number_barcode', 255);
            $table->float('billet_value', 21, 4)->nullable();
            $table->datetime('billet_maxdate')->nullable();
            $table->integer('billet_status');

            $table->integer('id_sale')->unsigned()->nullable();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->integer('id_purchase_order')->unsigned()->nullable();
            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');

            $table->integer('id_cashbook')->unsigned()->nullable();
            $table->foreign('id_cashbook')->references('id_cashbook')->on('sys_cashbooks');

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
        Schema::dropIfExists('sys_quotation_check');
        Schema::dropIfExists('sys_checks');
        Schema::dropIfExists('sys_sale_billet');
        Schema::dropIfExists('sys_billets');
    }
};
