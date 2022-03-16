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
            $table->char('provider_name', 45);
            $table->char('provider_corporate_name', 45);
            $table->integer('provider_ie');
            $table->integer('provider_cep');
            $table->char('provider_address_street', 45);
            $table->integer('provider_address_number');
            $table->char('provider_address_district', 45);
            $table->char('provider_address_city', 45);
            $table->char('provider_address_state', 2);
            $table->char('provider_address_coutry', 45);
            $table->integer('provider_active');
            $table->datetime('created_at');
            $table->integer('creted_by');


            $table->foreign('create_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
            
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
