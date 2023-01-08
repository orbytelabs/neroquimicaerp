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
        Schema::create('sys_purchase_reasons', function (Blueprint $table) {
            $table->increments('id_purchase_reason');
            $table->string('purchase_reason_name');
            $table->string('purchase_reason_description', 1024);
            $table->integer('created_by')->unsigned();

            $table->foreign('created_by')->references('id_user')->on('sys_users');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('sys_purchase_requests', function(Blueprint $table){
            $table->integer('id_purchase_reason')->unsigned();
            $table->foreign('id_purchase_reason')->references('id_purchase_reason')->on('sys_purchase_reasons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sys_purchase_reasons');
    }
};
