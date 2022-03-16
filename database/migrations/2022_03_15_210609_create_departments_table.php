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
            $table->id('id_department');
            $table->var('department_name', 45);
            $table->integer('department_active');
            $table->integer('id_cost_center');
            $table->integer('created_by');
            $table->datetime('created_at');

            $table->foreign('created_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('id_cost_center')->references('id_cost_center')->on('sys_cost_center')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_departments');
    }
};
