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
        Schema::create('sys_company', function (Blueprint $table) {
            $table->increments('id_company');
            $table->string('company_name', 45);
            $table->string('company_phone');
            $table->string('company_address', 255);
            $table->integer('company_smtp_port');
            $table->string('company_smtp_host', 45);
            $table->string('company_email', 180);
            $table->string('company_email_password', 255);
            $table->string('company_cnpj');
            $table->integer('company_ie');
            $table->integer('company_service_charge');
            $table->integer('company_pis');
            $table->integer('company_cofins');
            $table->integer('company_irpj');
            $table->integer('company_csll');
            $table->string('company_cep');
            $table->string('company_street', 1024);
            $table->string('company_city');
            $table->integer('company_number');
            $table->string('company_district');
            $table->string('company_state', 2);
            $table->string('company_country');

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
        Schema::dropIfExists('sys_company');
    }
};
