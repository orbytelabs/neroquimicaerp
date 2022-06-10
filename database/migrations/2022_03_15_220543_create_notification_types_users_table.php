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
        Schema::create('sys_notification_types_users', function (Blueprint $table) {
            $table->increments('id_notification_types_user');
            $table->integer('id_user')->unsigned();
            $table->integer('notification_type');

            $table->foreign('id_user')->references('id_user')->on('sys_users');
            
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
        Schema::dropIfExists('sys_notification_types_users');
    }
};
