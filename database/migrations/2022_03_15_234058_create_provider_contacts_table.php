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
                $table->id('id_provider_contact');
                $table->char('provider_contact_name', 45);
                $table->char('provider_contact_email', 45);
                $table->integer('provider_contact_phone')->nullable();
                $table->integer('provider_contact_main');
                $table->char('provider_contact_description', 45);
                $table->integer('created_by');
                $table->datetime('created_at');
                $table->integer('id_provider');
    
                $table->foreign('id_provider')->references('id_provider')->on('sys_providers')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_provider_contacts');
    }
};
