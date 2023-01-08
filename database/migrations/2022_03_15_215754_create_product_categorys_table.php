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
        Schema::create('sys_product_categorys', function (Blueprint $table) {
            $table->increments('id_product_category');
            $table->char('product_category_name', 255);
            $table->integer('product_category_active');
            $table->float('product_category_depreciation', 6, 4);
            $table->integer('product_category_lifespan');
            $table->integer('created_by')->unsigned();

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
        Schema::dropIfExists('sys_product_categorys');
    }
};
