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
        Schema::create('sys_stock', function (Blueprint $table) {
            $table->increments('id_stock');
            $table->string('stock_name', 255);
            $table->string('stock_description', 1024);
            $table->integer('id_department')->unsigned();
            $table->integer('stock_active');

            $table->foreign('id_department')->references('id_department')->on('sys_departments')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_stock');
    }
};
