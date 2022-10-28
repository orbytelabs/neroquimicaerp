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
        Schema::create('sys_clients', function (Blueprint $table) {
            $table->increments('id_client');
            $table->string('client_name');
            $table->string('client_corporate_name');
            $table->string('client_cnpj')->nullable();
            $table->string('client_ie')->nullable();
            $table->integer('client_cep');
            $table->string('client_address_street');
            $table->integer('client_address_number')->nullable();
            $table->string('client_address_district');
            $table->string('client_address_city');
            $table->string('client_address_country');
            $table->string('client_address_state', 2);
            $table->integer('client_active');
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
        Schema::dropIfExists('sys_clients');
    }
};
