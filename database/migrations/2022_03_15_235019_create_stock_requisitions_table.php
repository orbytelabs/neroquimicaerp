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
        Schema::create('sys_stock_requisitions', function (Blueprint $table) {
            $table->increments('id_stock_requisition');
            $table->integer('stock_requisition_origin')->unsigned();
            $table->integer('stock_requisition_requester')->unsigned();
            $table->integer('stock_requisition_destiny')->unsigned();
            $table->string('stock_requisition_obs', 1024)->nullable();
            $table->integer('is_production')->nullable();
            $table->integer('stock_requisition_status');

            $table->foreign('stock_requisition_origin')->references('id_stock')->on('sys_stock');
            $table->foreign('stock_requisition_destiny')->references('id_stock')->on('sys_stock');
            $table->foreign('stock_requisition_requester')->references('id_user')->on('sys_users');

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
        Schema::dropIfExists('sys_stock_requisitions');
    }
};
