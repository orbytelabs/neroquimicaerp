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
            $table->id('id_client');
            $table->char('client_name', 45);
            $table->char('client_corporate_name', 45);
            $table->integer('client_ie');
            $table->integer('client_cep');
            $table->char('client_address_street', 45);
            $table->integer('client_address_number');
            $table->char('client_address_district', 45);
            $table->char('cliente_address_city', 45);
            $table->char('cliente_address_coutry', 45);
            $table->char('cliente_address_state', 2);
            $table->integer('client_active');
            $table->datetime('created_at');
            $table->integer('created_by');
            $table->datetime('deleted_at');

            $table->foreign('created_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_clients');
    }
};
