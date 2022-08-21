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
        Schema::create('bank_account_transations', function (Blueprint $table) {
            $table->increments('id_bank_account_transation');
            $table->integer('bank_account_transation_type');
            $table->string('bank_account_transation_description');
            $table->float('bank_account_transation_value', 26, 6);
            $table->datetime('bank_account_transation_date');
            $table->integer('id_bank_account')->unsigned();
            $table->foreign('id_bank_account')->references('id_bank_account')->on('sys_bank_accounts');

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
        Schema::dropIfExists('bank_account_transations');
    }
};
