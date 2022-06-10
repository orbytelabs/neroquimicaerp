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
        Schema::create('provider_rates', function (Blueprint $table) {
            $table->increments('id_provider_rate');
            $table->integer('provider_rate_product')->unsigned();
            $table->integer('provider_rate_delivery')->unsigned();
            $table->integer('provider_rate_attendance')->unsigned();

            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id_user')->on('sys_users');

            $table->integer('id_provider')->unsigned();
            $table->foreign('id_provider')->references('id_provider')->on('sys_providers')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('provider_rates');
    }
};
