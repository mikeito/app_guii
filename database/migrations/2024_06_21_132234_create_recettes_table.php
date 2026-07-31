<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecettesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('recettes', function (Blueprint $table) {
            $table->increments('id_rec');
            $table->string('num_r', 25);
            $table->string('num_d', 25);
            $table->string('contribuable', 75);
            $table->integer('mt_apayer');
            $table->integer('penalite');
            $table->date('date_r');
            $table->string('ref_conv', 50);
            $table->integer('quote_apme');
            $table->integer('quote_crc');
            $table->timestamps();
            });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recettes');
    }

}
