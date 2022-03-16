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
            $table->id('id_stock');
            $table->char('stock_name', 45);
            $table->integer('id_departament');
            $table->integer('stock_active');
            $table->datetime('delete_at');

            $table->foreign('id_departament')->references('id_departament')->on('sys_departament')->onDelete('restrict')->onUpdate('restrict');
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
        Schema::dropIfExists('sys_stock');
    }
};
