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
            $table->id('id_stock_requisition');
            $table->integer('stock_requisition_origin');
            $table->integer('stock_requisition_requester');
            $table->integer('stock_requisition_destiny');
            $table->char('stock_requisition_obs', 256)->nullable();
            $table->datetime('created_at');

            $table->foreign('stock_requisition_origin')->references('id_stock')->on('sys_stock');
            $table->foreign('stock_requisition_destiny')->references('id_stock')->on('sys_stock');
            $table->foreign('stock_requisition_requester')->references('id_user')->on('sys_user');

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
        Schema::dropIfExists('sys_stock_requisitions');
    }
};
