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
            $table->char('user_f_name', 256);
            $table->char('user_s_name', 256);
            $table->integer('user_cpf');
            $table->char('user_email', 256);
            $table->char('username', 256);
            $table->string('user_password');
            $table->integer('user_attempts');
            $table->char('user_img', 256)->nullable();
            $table->string('user_verify_token')->nullable();
            $table->string('user_api_token');
            
            $table->integer('created_by');
            $table->foreign('created_by')->references('id')->on('sys_users');
            
            $table->integer('id_status');
            $table->foreign('id_status')->references('id')->on('sys_status')->onDelete('restrict')->onUpdate('restrict');

            $table->integer('id_department');
            $table->foreign('id_department')->references('id')->on('sys_department')->onDelete('restrict')->onUpdate('restrict');;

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
        Schema::dropIfExists('sys_users');
    }
};
