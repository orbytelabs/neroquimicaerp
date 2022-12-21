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
        Schema::create('sys_departments', function (Blueprint $table) {
            $table->increments('id_department');
            $table->string('department_name', 255);
            $table->string('department_description', 1024);
            $table->integer('department_active');
            $table->integer('id_cost_center')->unsigned();
            
            $table->timestamps();
            $table->foreign('id_cost_center')->references('id_cost_center')->on('sys_cost_center')->onDelete('restrict')->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sys_departments');
    }
};
