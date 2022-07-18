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
        Schema::create('sys_contracts', function (Blueprint $table) {
            
            $table->id('id_contract');
            $table->datetime('contract_expiration');
            $table->float('value_month_contract');
            $table->integer('id_status');
            $table->string('contract_file');
            $table->integer('id_client')->unsigned();

            $table->foreign('id_client')->references('id_client')->on('sys_clients');

            $table->softDeletes();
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
        Schema::dropIfExists('contracts');
    }
};
