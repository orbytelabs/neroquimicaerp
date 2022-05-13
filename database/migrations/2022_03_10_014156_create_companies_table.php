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
            $table->char('company_name', 45);
            $table->integer('company_phone');
            $table->char('company_address', 45);
            $table->integer('company_smtp_port');
            $table->char('company_smtp_host', 45);
            $table->char('company_email', 180);
            $table->char('company_email_password', 45);
            $table->integer('company_cnpj');
            $table->integer('company_ie');
            $table->integer('company_service_charge');
            $table->integer('company_pis');
            $table->integer('company_cofins');
            $table->integer('company_irpj');
            $table->integer('company_csll');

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
