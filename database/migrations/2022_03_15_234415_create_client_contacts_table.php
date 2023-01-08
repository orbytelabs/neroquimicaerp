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
        Schema::create('sys_client_contacts', function (Blueprint $table) {
            $table->increments('id_client_contact');
            $table->string('client_contact_name', 45);
            $table->string('client_contact_email', 45);
            $table->string('client_contact_phone', 16)->nullable();
            $table->integer('client_contact_main');
            $table->string('client_contact_description', 1024);
            $table->integer('created_by')->unsigned();
            $table->integer('id_client')->unsigned();

            $table->foreign('id_client')->references('id_client')->on('sys_clients')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('created_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_client_contacts');
    }
};
