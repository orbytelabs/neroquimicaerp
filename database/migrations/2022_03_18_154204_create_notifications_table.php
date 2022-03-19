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
            $table->id('id_notification');

            $table->integer('id_user');
            $table->varchar('notification_title', 45);
            $table->varchar('notification_body', 45);
            $table->varchar('notification_url', 1024);
            $table->integer('notification_read');
            $table->integer('notification_type');
            $table->datetime('created_by');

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
