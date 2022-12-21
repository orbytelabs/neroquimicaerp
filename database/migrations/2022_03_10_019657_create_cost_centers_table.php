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
        Schema::create('sys_cost_center', function (Blueprint $table) {
            $table->increments('id_cost_center');
            $table->char('cost_center_name', 255);
            $table->integer('cost_center_active');
            $table->float('cost_center_spending_goal', 21, 4);
            $table->float('cost_center_profit_goal', 21, 4);
            $table->string('cost_center_description', 1024);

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
        Schema::dropIfExists('sys_cost_centers');
    }
};
