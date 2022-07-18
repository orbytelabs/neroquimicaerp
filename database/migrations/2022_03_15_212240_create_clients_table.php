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
            $table->char('client_name', 45);
            $table->char('client_corporate_name', 45);
            $table->string('client_cnpj')->nullable();
            $table->char('client_ie', 30);
            $table->integer('client_cep');
            $table->char('client_address_street', 45);
            $table->integer('client_address_number');
            $table->char('client_address_district', 45);
            $table->char('client_address_city', 45);
            $table->char('client_address_country', 45);
            $table->char('client_address_state', 2);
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
