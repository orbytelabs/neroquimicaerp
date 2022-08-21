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
        Schema::create('sys_service_expenses', function (Blueprint $table) {

            $table->increments('id_service_expense');

            $table->integer('id_service')->unsigned()->nullable();
            $table->integer('id_product')->unsigned()->nullable();
            $table->string('service_expense_name')->nullable();
            $table->integer('service_expense_qty');
            $table->integer('service_expense_medium');
            $table->float('service_expense_total');
            $table->string('service_expense_unit')->nullable();

            $table->foreign('id_product')->references('id_product')->on('sys_products');
            $table->foreign('id_service')->references('id_service')->on('sys_services');

            $table->timestamps();
        });

        Schema::create('sys_sale_service_expenses', function (Blueprint $table){
            $table->increments('id_sale_service_expense');

            $table->float('sale_service_expense_quantity', 21, 4);
            $table->float('sale_service_expense_seller_commission', 6, 3);
            $table->float('sale_service_expense_admin_tax', 6, 3);
            $table->float('sale_service_expense_packing_price', 21, 5);
            $table->float('sale_service_expense_expenses', 21, 5);
            $table->float('sale_service_expense_total_price', 21, 5);

            $table->integer('id_product_batch')->unsigned()->nullable();
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_batches');

            $table->integer('id_sale')->unsigned();
            $table->foreign('id_sale')->references('id_sale')->on('sys_sales');

            $table->integer('id_service_expense')->unsigned()->nullable();
            $table->foreign('id_service_expense')->references('id_service_expense')->on('sys_service_expenses');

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
        Schema::dropIfExists('sys_service_expenses');
    }
};
