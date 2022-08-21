<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     *  
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sys_services', function (Blueprint $table) {
            
            $table->increments('id_service');
            $table->string('service_name');
            $table->string('service_description');
            $table->integer('service_percentage');
            $table->float('service_taxes');
            $table->float('service_inss');

           
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('sys_sales', function(Blueprint $table){
            $table->integer('id_service')->unsigned()->nullable();
            $table->foreign('id_service')->references('id_service')->on('sys_services');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sys_services');
    }
};
