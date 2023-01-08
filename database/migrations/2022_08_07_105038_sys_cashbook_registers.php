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
        //
        Schema::create('sys_cashbook_registers', function(Blueprint $table){
            $table->increments('id_cashbook_register');
            $table->datetime('cashbook_register_paymentday');
            $table->float('cashbook_register_value', 21, 4);

            $table->integer('id_cashbook')->unsigned();
            $table->foreign('id_cashbook')->references('id_cashbook')->on('sys_cashbooks');

            $table->integer('id_bank_account')->unsigned();
            $table->foreign('id_bank_account')->references('id_bank_account')->on('sys_bank_accounts');

            $table->integer('id_billet')->unsigned()->nullable();
            $table->foreign('id_billet')->references('id_billet')->on('sys_billets');

            $table->integer('id_check')->unsigned()->nullable();
            $table->foreign('id_check')->references('id_check')->on('sys_checks');
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('bank_account_transations', function(Blueprint $table){
            $table->integer('id_cashbook_register')->unsigned()->nullable();
            $table->foreign('id_cashbook_register')->references('id_cashbook_register')->on('sys_cashbook_registers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::dropIfExists('sys_cashbook_registers');
    }
};
