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
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->increments('id_shipping_rate');
            $table->integer('shipping_rate_time');
            $table->integer('shipping_rate_attendance');
            
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id_user')->on('sys_users');

            $table->integer('id_shipping')->unsigned();
            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings')->onDelete('restrict')->onUpdate('restrict');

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
        Schema::dropIfExists('shipping_rates');
    }
};
