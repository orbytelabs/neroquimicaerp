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
        Schema::create('sys_product_types', function (Blueprint $table) {
            $table->increments('id_product_type');
            $table->char('product_type_name', 255);
            $table->integer('product_type_active');
            $table->integer('product_type_composition');
            $table->integer('product_patrimony');
            $table->integer('is_service');
            $table->integer('product_consumption');
            $table->integer('created_by')->unsigned();

            $table->foreign('created_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');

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
        Schema::dropIfExists('sys_product_types');
    }
};
