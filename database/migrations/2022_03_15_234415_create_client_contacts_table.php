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
            $table->id('id_client_contact');
            $table->char('client_contact_name', 45);
            $table->char('client_contact_email', 45);
            $table->integer('client_contact_phone')->nullable();
            $table->integer('client_contact_main');
            $table->char('client_contact_description', 45);
            $table->integer('created_by');
            $table->datetime('created_at');
            $table->datetime('delete_by');
            $table->integer('id_client');

            $table->foreign('id_client')->references('id_client')->on('sys_clients')->onDelete('restrict')->onUpdate('restrict');
            $table->foreign('created_by')->references('id_user')->on('sys_users')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_client_contacts');
    }
};
