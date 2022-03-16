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
        Schema::create('sys_product_patrimony', function (Blueprint $table) {
            $table->id('id_product_patrimony');
            $table->char('product_patrimony_tag', 45);
            $table->datetime('product_patrimony_date');
            $table->char('product_patrimony_model',45);
            $table->char('product_patrimony_brand',45);
            $table->char('product_patrimony_serial',45);
            $table->char('product_patrimony_specs',45);
            $table->char('product_patrimony_acessories',45);
            $table->integer('id_product_batch');
            $table->integer('id_department');

            $table->foreign('id_department')->references('id_department')-on('sys_departament');
            $table->foreign('id_product_batch')->references('id_product_batch')->on('sys_product_bacthes');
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
        Schema::dropIfExists('sys_product_patrimony');
    }
};
