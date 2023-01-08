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
        Schema::create('sys_bank_accounts', function (Blueprint $table) {
            $table->increments('id_bank_account');
            $table->integer('bank_account_number');
            $table->integer('bank_account_agency');
            $table->string('bank_account_desc', 1024);
            $table->char('bank_account_name', 60);
            $table->float('bank_account_transfertax', 5, 2);
            $table->float('bank_account_withdrawtax', 5, 2);
            $table->float('bank_account_maintenance', 5, 2);
            $table->string('bank_account_code');
            $table->string('bank_account_wallet')->nullable();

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
        Schema::dropIfExists('sys_bank_accounts');
    }
};
