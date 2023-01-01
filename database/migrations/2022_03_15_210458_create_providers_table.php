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
        Schema::create('sys_providers', function (Blueprint $table) {
            $table->increments('id_provider');
            $table->string('provider_name');
            $table->string('provider_corporate_name');
            $table->string('provider_ie');
            $table->integer('provider_cep');
            $table->string('provider_address_street');
            $table->string('provider_address_number')->nullable();
            $table->string('provider_address_district');
            $table->string('provider_address_city');
            $table->string('provider_address_state', 2);
            $table->string('provider_address_country');
            $table->string('provider_cnpj')->nullable();
            $table->integer('provider_active');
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
        Schema::dropIfExists('sys_providers');
    }
};
