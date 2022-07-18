<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     *  
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id('id_service');
            $table->string('service_name');
            $table->string('service_description');
            $table->integer('service_percentage');
            $table->integer('id_product');
            $table->integer('service_product_qty');
            $table->integer('service_product_medium');
            $table->integer('service_total_product');
            $table->string('service_manual');
            $table->integer('service_manual_qty');
            $table->float('service_medium_value');
            $table->integer('service_manual_total');
            $table->float('service_manual_value');
            $table->integer('service_manual_unit');

            $table->softDeletes();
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
        Schema::dropIfExists('services');
    }
};
