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
        Schema::create('sys_users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('user_f_name');
            $table->string('user_s_name');
            $table->unsignedBigInteger('user_cpf')->unsigned();
            $table->string('user_email');
            $table->string('username');
            $table->string('password');
            $table->integer('user_attempts')->nullable();
            $table->string('user_img')->nullable();
            $table->string('user_verify_token')->nullable();
            $table->string('user_api_token')->nullable();
            
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id_user')->on('sys_users');
            
            $table->integer('id_status')->unsigned()->nullable();;
            $table->foreign('id_status')->references('id_status')->on('sys_status')->onDelete('restrict')->onUpdate('restrict');

            $table->integer('id_department')->unsigned()->nullable();;
            $table->foreign('id_department')->references('id_department')->on('sys_departments')->onDelete('restrict')->onUpdate('restrict');;

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('sys_departments', function (Blueprint $table) {
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id_user')->on('sys_users');
        });

        Schema::table('sys_cost_center', function (Blueprint $table) {
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id_user')->on('sys_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sys_users');
    }
};
