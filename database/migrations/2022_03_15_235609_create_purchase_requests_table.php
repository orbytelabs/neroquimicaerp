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
        Schema::create('sys_purchase_requests', function (Blueprint $table) {
            $table->increments('id_purchase_requests');
            $table->datetime('created_at');
            $table->datetime('purchase_request_maxdate');
            $table->integer('id_stock')->unsigned();
            $table->integer('purchase_request_buyer')->unsigned();
            $table->integer('purchase_request_aprroved');

            $table->foreign('id_stock')->references('id_stock')->on('sys_stock');
            $table->foreign('purchase_request_buyer')->references('id_user')->on('sys_users');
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
        Schema::dropIfExists('sys_purchase_requests');
    }
};
