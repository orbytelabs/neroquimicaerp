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
        Schema::create('sys_shippings', function (Blueprint $table) {
            $table->increments('id_shipping');
            $table->string('shipping_name', 45);
            $table->string('shipping_corporate_name', 45);
            $table->string('shipping_cnpj')->nullable();
            $table->char('shipping_ie', 30);
            $table->integer('shipping_cep');
            $table->string('shipping_address_street', 255);
            $table->integer('shipping_address_number');
            $table->string('shipping_address_district', 255);
            $table->string('shipping_address_city', 255);
            $table->string('shipping_address_state', 2);
            $table->string('shipping_address_country', 255);
            $table->integer('shipping_active');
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
        Schema::dropIfExists('sys_shippings');
    }
};
