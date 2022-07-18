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
        Schema::create('sys_contract_files', function (Blueprint $table) {
            
            $table->increments('id_contract_file');

            $table->string('contract_file');
            $table->integer('status');
            $table->integer('id_contract')->unsigned();

            $table->foreign('id_contract')->references('id_contract')->on('sys_contracts');



            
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
        Schema::dropIfExists('contract_files');
    }
};
