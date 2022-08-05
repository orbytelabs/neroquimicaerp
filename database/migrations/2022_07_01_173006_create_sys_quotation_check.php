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
            $table->datetime('quotation_check_maxdate')->nullable();

            $table->integer('id_quotation')->unsigned();
            $table->foreign('id_quotation')->references('id_quotation')->on('sys_quotations');

            $table->timestamps();
        });

        Schema::create('sys_sale_billet', function (Blueprint $table) {
            $table->increments('id_sale_billet');
            $table->string('sale_billet_number');
            $table->float('sale_billet_value', 21, 4)->nullable();
            $table->datetime('sale_billet_maxdate')->nullable();

            $table->integer('id_sale')->unsigned();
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
        Schema::dropIfExists('sys_quotation_check');
        Schema::dropIfExists('sys_sale_billet');
    }
};
