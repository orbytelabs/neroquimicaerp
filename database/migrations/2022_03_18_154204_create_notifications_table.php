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
        Schema::create('notifications', function (Blueprint $table) {
            $table->increments('id_notification');

            $table->integer('id_user')->unsigned();
            $table->string('notification_title', 120);
            $table->string('notification_body', 1024);
            $table->string('notification_url', 1024);
            $table->integer('notification_read');
            $table->integer('notification_type');
            $table->string('notifications_icon', 120);
            $table->integer('created_by');

            $table->foreign('id_user')->references('id_user')->on('sys_users');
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
        Schema::dropIfExists('notifications');
    }
};
