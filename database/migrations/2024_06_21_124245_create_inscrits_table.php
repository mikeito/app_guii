<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInscritsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('inscrits', function (Blueprint $table) {
            $table->increments('id_ins');
            $table->string('num_i', 25);
            $table->string('nom_dem', 75);
            $table->string('dom_siege', 75);
            $table->string('nat_jur', 50);
            $table->string('adresse', 75);
            $table->string('sexe', 1);
            $table->string('genre', 1);
            $table->string('type', 1);
            $table->integer('tel');
            $table->string('email', 50);
            $table->string('nation', 50);
            $table->string('niu', 50);
            $table->string('cnircmm', 50);
            $table->date('date_cni');
            $table->string('lieu_cni', 50);
            $table->string('dirigeant', 75);
            $table->string('statut', 1);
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
        Schema::dropIfExists('inscrits');
    }
}
