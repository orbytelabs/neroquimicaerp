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
        Schema::create('sys_shipping_contacts', function (Blueprint $table) {
            $table->increments('id_shipping_contact');
            $table->string('shipping_contact_name', 255);
            $table->string('shipping_contact_email', 45);
            $table->string('shipping_contact_phone')->nullable();
            $table->integer('shipping_contact_main');
            $table->string('shipping_contact_description', 1024);
            $table->integer('created_by')->unsigned();
            $table->integer('id_shipping')->unsigned();

            $table->foreign('id_shipping')->references('id_shipping')->on('sys_shippings')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_shipping_contacts');
    }
};
