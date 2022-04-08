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
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->increments('id_purchase_invoice');
            $table->integer('id_purchase_order')->unsigned();
            $table->integer('id_provider')->unsigned();
            $table->datetime('purchase_invoice_date');
            $table->integer('purchase_invoice_model');
            $table->integer('purchase_invoice_series');
            $table->integer('purchase_invoice_number');
            $table->char('purchase_invoice_issue');
            $table->integer('purchase_invoice_situation');
            $table->char('purchase_invoice_key', 255);
            $table->float('purchase_invoice_bicms', 5, 2);
            $table->float('purchase_invoice_icmsvalue', 5, 2);
            $table->float('purchase_invoice_bicmsst', 5, 2);
            $table->float('purchase_invoice_icmsstvalue', 5, 2);
            $table->float('purchase_invoice_productsvalue', 5, 2);
            $table->float('purchase_invoice_value', 5, 2);
            $table->float('purchase_invoice_shippingvalue', 5, 2);
            $table->float('purchase_invoice_insurance', 5, 2);
            $table->float('purchase_invoice_outhersvalue', 5, 2);
            $table->float('purchase_invoice_ipivalue', 5, 2);
            $table->float('purchase_invoice_discount', 5, 2);
            $table->float('purchase_invoice_piscofins', 5, 2);
            $table->float('purchase_invoice_servicent', 5, 2);
            $table->float('purchase_invoice_icmsstcomp', 5, 2);


            $table->foreign('id_purchase_order')->references('id_purchase_order')->on('sys_purchase_orders');
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers');
            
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
        Schema::dropIfExists('purchase_invoices');
    }
};
