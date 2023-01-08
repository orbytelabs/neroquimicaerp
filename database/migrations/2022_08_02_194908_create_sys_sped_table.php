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
        Schema::create('sys_sped', function (Blueprint $table) {
            $table->increments('id_sped');
            $table->string('sped_name');
            $table->integer('sped_block_k');
            $table->integer('id_user')->unsigned();
            $table->datetime('sped_reference_date');

            $table->foreign('id_user')->references('id_user')->on('sys_users');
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
        Schema::dropIfExists('sys_sped');
    }
};
