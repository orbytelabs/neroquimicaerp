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
        Schema::create('sys_provider_contacts', function (Blueprint $table) {
            $table->increments('id_provider_contact');
            $table->string('provider_contact_name', 255);
            $table->string('provider_contact_email', 45);
            $table->string('provider_contact_phone')->nullable();
            $table->integer('provider_contact_main');
            $table->string('provider_contact_description', 1024);
            $table->integer('created_by')->unsigned();
            $table->integer('id_provider')->unsigned();

            $table->foreign('id_provider')->references('id_provider')->on('sys_providers')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_provider_contacts');
    }
};
